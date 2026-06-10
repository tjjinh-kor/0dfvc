<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();

$id          = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$isEdit      = $id > 0;
$_admin_page = 'company_news';
$_page_title = $isEdit ? '회사소식 수정' : '회사소식 등록';

// ── POST: 저장 ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $title   = trim($_POST['title']    ?? '');
    $writer  = trim($_POST['writer']   ?? '관리자');
    $regDate = trim($_POST['reg_date'] ?? date('Y-m-d'));
    $source  = trim($_POST['source']   ?? '');
    $url     = trim($_POST['url']      ?? '');
    $content = trim($_POST['content']  ?? '');

    $errors = [];
    if ($title === '')   $errors[] = '제목을 입력해주세요.';
    if ($content === '') $errors[] = '본문을 입력해주세요.';
    if ($regDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $regDate)) {
        $errors[] = '등록일 형식이 올바르지 않습니다. (YYYY-MM-DD)';
    }

    if (empty($errors)) {
        try {
            $db = get_db();
            if ($isEdit) {
                $db->prepare(
                    'UPDATE company_news
                     SET title=?, writer=?, reg_date=?, source=?, url=?, content=?, updated_at=NOW()
                     WHERE id=?'
                )->execute([$title, $writer, $regDate, $source, $url, $content, $id]);
                flash('success', '회사소식이 수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO company_news (title, writer, reg_date, source, url, content, views)
                     VALUES (?, ?, ?, ?, ?, ?, 0)'
                )->execute([$title, $writer, $regDate, $source, $url, $content]);
                flash('success', '회사소식이 등록되었습니다.');
            }
            header('Location: ' . BASE_PATH . '/admin/company_news_list.php');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'DB 오류: ' . $e->getMessage();
        }
    }

    // 오류 시 입력값 유지
    $row = compact('title', 'writer', 'regDate', 'source', 'url', 'content');

} else {
    // GET: 기존 데이터 로드 (수정) 또는 기본값 (등록)
    $row = [
        'title'   => '',
        'writer'  => '관리자',
        'regDate' => date('Y-m-d'),
        'source'  => '',
        'url'     => '',
        'content' => '',
    ];
    $errors = [];

    if ($isEdit) {
        try {
            $stmt = get_db()->prepare(
                'SELECT id, title, writer, reg_date, source, url, content FROM company_news WHERE id = ?'
            );
            $stmt->execute([$id]);
            $fetched = $stmt->fetch();
            if (!$fetched) {
                flash('error', '존재하지 않는 소식입니다.');
                header('Location: ' . BASE_PATH . '/admin/company_news_list.php');
                exit;
            }
            $row = [
                'title'   => $fetched['title'],
                'writer'  => $fetched['writer'],
                'regDate' => $fetched['reg_date'],
                'source'  => $fetched['source'],
                'url'     => $fetched['url'],
                'content' => $fetched['content'],
            ];
        } catch (Throwable $e) {
            flash('error', 'DB 오류: ' . $e->getMessage());
            header('Location: ' . BASE_PATH . '/admin/company_news_list.php');
            exit;
        }
    }
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <span class="panel-title"><?= e($_page_title) ?></span>
    <a href="<?= BASE_PATH ?>/admin/company_news_list.php" class="btn btn-secondary btn-sm">← 목록으로</a>
  </div>
  <div class="panel-body">

    <?php if (!empty($errors)): ?>
    <div class="flash flash-error" style="margin:0 0 16px">
      <?= implode('<br>', array_map('e', $errors)) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_PATH ?>/admin/company_news_form.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">

      <!-- 제목 -->
      <div class="form-row">
        <label for="f-title">제목<span class="req">*</span></label>
        <input type="text" id="f-title" name="title"
               value="<?= e($row['title']) ?>" maxlength="300" required
               placeholder="뉴스 제목을 입력하세요">
      </div>

      <!-- 글쓴이 · 등록일 -->
      <div class="form-grid">
        <div class="form-row">
          <label for="f-writer">글쓴이</label>
          <input type="text" id="f-writer" name="writer"
                 value="<?= e($row['writer']) ?>" maxlength="80"
                 placeholder="관리자">
        </div>
        <div class="form-row">
          <label for="f-reg-date">등록일<span class="req">*</span></label>
          <input type="date" id="f-reg-date" name="reg_date"
                 value="<?= e($row['regDate']) ?>" required>
        </div>
      </div>

      <!-- 출처 · 원문 URL -->
      <div class="form-grid">
        <div class="form-row">
          <label for="f-source">출처</label>
          <input type="text" id="f-source" name="source"
                 value="<?= e($row['source']) ?>" maxlength="200"
                 placeholder="예: 농민신문, 대전일보 (없으면 공란)">
        </div>
        <div class="form-row">
          <label for="f-url">원문 URL</label>
          <input type="url" id="f-url" name="url"
                 value="<?= e($row['url']) ?>" maxlength="500"
                 placeholder="https://... (없으면 공란)">
        </div>
      </div>

      <!-- 본문 -->
      <div class="form-row">
        <label for="f-content">본문<span class="req">*</span></label>
        <textarea id="f-content" name="content" rows="18" required
                  placeholder="본문 내용을 입력하세요. HTML 태그를 그대로 사용할 수 있습니다."><?= e($row['content']) ?></textarea>
        <div class="hint">HTML 태그 허용 — &lt;p&gt;, &lt;ul&gt;, &lt;strong&gt; 등 사용 가능합니다.</div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? '수정 저장' : '등록' ?></button>
        <a href="<?= BASE_PATH ?>/admin/company_news_list.php" class="btn btn-secondary">취소</a>
        <?php if ($isEdit): ?>
          <a href="<?= BASE_PATH ?>/company/news-view.php?id=<?= $id ?>" target="_blank"
             class="btn btn-link" style="margin-left:auto">프론트 미리보기 ↗</a>
        <?php endif; ?>
      </div>
    </form>

  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
