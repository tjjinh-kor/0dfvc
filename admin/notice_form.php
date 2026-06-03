<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();

$id       = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$isEdit   = $id > 0;
$_admin_page = 'notice';
$_page_title = $isEdit ? '공지사항 수정' : '공지사항 등록';

// ── POST: 저장 ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $title    = trim($_POST['title']   ?? '');
    $content  = trim($_POST['content'] ?? '');
    $author   = trim($_POST['author']  ?? '관리자');
    $isPinned = isset($_POST['is_pinned']) ? 1 : 0;

    $errors = [];
    if ($title === '')   $errors[] = '제목을 입력해주세요.';
    if ($content === '') $errors[] = '내용을 입력해주세요.';

    if (empty($errors)) {
        try {
            $db = get_db();
            if ($isEdit) {
                $db->prepare(
                    'UPDATE notice SET title=?, content=?, author=?, is_pinned=?, updated_at=NOW()
                     WHERE id=?'
                )->execute([$title, $content, $author, $isPinned, $id]);
                flash('success', '공지사항이 수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO notice (title, content, author, is_pinned, view_count)
                     VALUES (?, ?, ?, ?, 0)'
                )->execute([$title, $content, $author, $isPinned]);
                flash('success', '공지사항이 등록되었습니다.');
            }
            header('Location: ' . BASE_PATH . '/admin/notice_list.php');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'DB 오류: ' . $e->getMessage();
        }
    }

    // 오류 시 입력값 유지
    $row = compact('title', 'content', 'author', 'isPinned');

} else {
    // GET: 기존 데이터 로드 (수정) 또는 초기값 (등록)
    $row = ['title' => '', 'content' => '', 'author' => '관리자', 'isPinned' => 0];
    $errors = [];

    if ($isEdit) {
        try {
            $stmt = get_db()->prepare('SELECT * FROM notice WHERE id = ?');
            $stmt->execute([$id]);
            $fetched = $stmt->fetch();
            if (!$fetched) {
                flash('error', '존재하지 않는 공지사항입니다.');
                header('Location: ' . BASE_PATH . '/admin/notice_list.php');
                exit;
            }
            $row = [
                'title'    => $fetched['title'],
                'content'  => $fetched['content'],
                'author'   => $fetched['author'],
                'isPinned' => (int)$fetched['is_pinned'],
            ];
        } catch (Throwable $e) {
            flash('error', 'DB 오류: ' . $e->getMessage());
            header('Location: ' . BASE_PATH . '/admin/notice_list.php');
            exit;
        }
    }
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <span class="panel-title"><?= e($_page_title) ?></span>
    <a href="<?= BASE_PATH ?>/admin/notice_list.php" class="btn btn-secondary btn-sm">← 목록으로</a>
  </div>
  <div class="panel-body">

    <?php if (!empty($errors)): ?>
    <div class="flash flash-error" style="margin:0 0 16px">
      <?= implode('<br>', array_map('e', $errors)) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_PATH ?>/admin/notice_form.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">

      <div class="form-row">
        <label for="f-title">제목<span class="req">*</span></label>
        <input type="text" id="f-title" name="title"
               value="<?= e($row['title']) ?>" maxlength="300" required>
      </div>

      <div class="form-grid" style="margin-bottom:4px">
        <div class="form-row">
          <label for="f-author">작성자</label>
          <input type="text" id="f-author" name="author"
                 value="<?= e($row['author']) ?>" maxlength="50">
        </div>
        <div class="form-row" style="display:flex;align-items:center;padding-top:26px">
          <div class="form-check">
            <input type="checkbox" id="f-pinned" name="is_pinned" value="1"
                   <?= $row['isPinned'] ? 'checked' : '' ?>>
            <label for="f-pinned">상단 고정</label>
          </div>
        </div>
      </div>

      <div class="form-row">
        <label for="f-content">내용<span class="req">*</span></label>
        <textarea id="f-content" name="content" rows="14" required><?= e($row['content']) ?></textarea>
        <div class="hint">줄바꿈이 그대로 표시됩니다.</div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? '수정 저장' : '등록' ?></button>
        <a href="<?= BASE_PATH ?>/admin/notice_list.php" class="btn btn-secondary">취소</a>
        <?php if ($isEdit): ?>
          <a href="<?= BASE_PATH ?>/support/notice-view.php?id=<?= $id ?>" target="_blank"
             class="btn btn-link" style="margin-left:auto">프론트 미리보기 ↗</a>
        <?php endif; ?>
      </div>
    </form>

  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
