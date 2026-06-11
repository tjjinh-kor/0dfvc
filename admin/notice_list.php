<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'notice';
$_page_title = '공지사항 관리';

// ── POST: 삭제 ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        try {
            $db = get_db();
            delete_notice_files_cascade($db, $id);
            $db->prepare('DELETE FROM notice WHERE id = ?')->execute([$id]);
            flash('success', '공지사항이 삭제되었습니다.');
        } catch (Throwable $e) {
            flash('error', '삭제 중 오류가 발생했습니다: ' . $e->getMessage());
        }
    }
    header('Location: ' . BASE_PATH . '/admin/notice_list.php');
    exit;
}

// ── GET: 목록 ─────────────────────────────────────────────
$page    = max(1, (int)($_GET['page'] ?? 1));
$keyword = trim($_GET['q'] ?? '');
$perPage = 20;

$rows  = [];
$pager = ['total' => 0, 'page' => 1, 'last_page' => 1];

try {
    $db     = get_db();
    $where  = '';
    $params = [];
    if ($keyword !== '') {
        $where         = 'WHERE title LIKE :kw';
        $params[':kw'] = '%' . $keyword . '%';
    }

    $cntStmt = $db->prepare("SELECT COUNT(*) FROM notice {$where}");
    $cntStmt->execute($params);
    $total = (int)$cntStmt->fetchColumn();
    $pager  = pagination_data($total, $page, $perPage);

    $stmt2  = $db->prepare(
        "SELECT id, title, author, is_pinned, view_count, created_at
         FROM notice {$where}
         ORDER BY is_pinned DESC, created_at DESC
         LIMIT {$pager['per_page']} OFFSET {$pager['offset']}"
    );
    $stmt2->execute($params);
    $rows = $stmt2->fetchAll();
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <!-- 검색 -->
    <form class="filter-bar" method="GET" action="<?= BASE_PATH ?>/admin/notice_list.php">
      <input type="text" name="q" value="<?= e($keyword) ?>"
             placeholder="제목 검색" style="width:220px">
      <button type="submit" class="btn btn-secondary btn-sm">검색</button>
      <?php if ($keyword): ?>
        <a href="<?= BASE_PATH ?>/admin/notice_list.php" class="btn btn-link btn-sm">초기화</a>
      <?php endif; ?>
    </form>
    <a href="<?= BASE_PATH ?>/admin/notice_form.php" class="btn btn-primary btn-sm">+ 공지 등록</a>
  </div>

  <div class="panel-body no-pad">
    <table class="adm-table">
      <thead>
        <tr>
          <th class="cent" style="width:50px">번호</th>
          <th class="cent" style="width:60px">고정</th>
          <th>제목</th>
          <th style="width:80px">작성자</th>
          <th class="cent" style="width:75px">조회수</th>
          <th class="cent" style="width:120px">작성일</th>
          <th class="cent" style="width:110px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="7" class="no-data">공지사항이 없습니다.</td></tr>
        <?php else: foreach ($rows as $i => $n):
          $num = $pager['total'] - $pager['offset'] - $i;
        ?>
        <tr>
          <td class="cent text-muted"><?= $num ?></td>
          <td class="cent">
            <?= $n['is_pinned'] ? '<span class="badge badge-primary">고정</span>' : '-' ?>
          </td>
          <td class="tbl-ellipsis">
            <a href="<?= BASE_PATH ?>/admin/notice_form.php?id=<?= $n['id'] ?>"><?= e($n['title']) ?></a>
          </td>
          <td class="text-muted"><?= e($n['author'] ?? '') ?></td>
          <td class="cent text-muted"><?= number_format($n['view_count']) ?></td>
          <td class="cent text-muted"><?= substr($n['created_at'], 0, 10) ?></td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <a href="<?= BASE_PATH ?>/admin/notice_form.php?id=<?= $n['id'] ?>" class="btn btn-secondary btn-xs">수정</a>
              <form method="POST" class="del-form" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $n['id'] ?>">
                <button type="submit" class="btn btn-danger btn-xs">삭제</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <!-- 페이지네이션 -->
    <?php if ($pager['last_page'] > 1): ?>
    <div class="pagination">
      <?php
      $qs = $keyword ? '&q=' . urlencode($keyword) : '';
      $p  = $pager['page'];
      $lp = $pager['last_page'];
      ?>
      <a href="?page=<?= max(1, $p-1) ?><?= $qs ?>" class="pg-btn <?= $p <= 1 ? 'disabled' : '' ?>">&#8249;</a>
      <?php for ($i = max(1, $p-3); $i <= min($lp, $p+3); $i++): ?>
        <a href="?page=<?= $i ?><?= $qs ?>" class="pg-btn <?= $i === $p ? 'is-active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
      <a href="?page=<?= min($lp, $p+1) ?><?= $qs ?>" class="pg-btn <?= $p >= $lp ? 'disabled' : '' ?>">&#8250;</a>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
