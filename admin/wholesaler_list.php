<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'wholesaler';
$_page_title = '중도매인 관리';

// ── POST: 삭제 ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        try {
            get_db()->prepare('DELETE FROM wholesalers WHERE id = ?')->execute([$id]);
            flash('success', '중도매인이 삭제되었습니다.');
        } catch (Throwable $e) {
            flash('error', '삭제 중 오류가 발생했습니다: ' . $e->getMessage());
        }
    }
    header('Location: ' . BASE_PATH . '/admin/wholesaler_list.php');
    exit;
}

// ── GET: 목록 ─────────────────────────────────────────────────
$page     = max(1, (int)($_GET['page'] ?? 1));
$keyword  = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$perPage  = 20;

$rows  = [];
$pager = ['total' => 0, 'page' => 1, 'last_page' => 1];

try {
    $db     = get_db();
    $where  = [];
    $params = [];

    if ($keyword !== '') {
        $where[]       = 'company_name LIKE :kw';
        $params[':kw'] = '%' . $keyword . '%';
    }
    if ($category !== '') {
        $where[]        = 'category = :cat';
        $params[':cat'] = $category;
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $cntStmt = $db->prepare("SELECT COUNT(*) FROM wholesalers {$whereSQL}");
    $cntStmt->execute($params);
    $total = (int)$cntStmt->fetchColumn();
    $pager = pagination_data($total, $page, $perPage);

    $stmt = $db->prepare(
        "SELECT id, brokcode, category, company_name, representative, phone, is_active, sort_order
         FROM wholesalers {$whereSQL}
         ORDER BY category ASC, sort_order ASC, brokcode ASC
         LIMIT {$pager['per_page']} OFFSET {$pager['offset']}"
    );
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <form class="filter-bar" method="GET" action="<?= BASE_PATH ?>/admin/wholesaler_list.php">
      <select name="category" style="width:90px">
        <option value="">전체</option>
        <option value="과일" <?= $category === '과일' ? 'selected' : '' ?>>과일</option>
        <option value="채소" <?= $category === '채소' ? 'selected' : '' ?>>채소</option>
      </select>
      <input type="text" name="q" value="<?= e($keyword) ?>"
             placeholder="상호명 검색" style="width:180px">
      <button type="submit" class="btn btn-secondary btn-sm">검색</button>
      <?php if ($keyword || $category): ?>
        <a href="<?= BASE_PATH ?>/admin/wholesaler_list.php" class="btn btn-link btn-sm">초기화</a>
      <?php endif; ?>
    </form>
    <a href="<?= BASE_PATH ?>/admin/wholesaler_form.php" class="btn btn-primary btn-sm">+ 중도매인 등록</a>
  </div>

  <div class="panel-body no-pad">
    <table class="adm-table">
      <thead>
        <tr>
          <th class="cent" style="width:50px">번호</th>
          <th class="cent" style="width:70px">중도매인번호</th>
          <th class="cent" style="width:60px">부류</th>
          <th>상호명</th>
          <th style="width:80px">대표자</th>
          <th style="width:120px">연락처</th>
          <th class="cent" style="width:60px">노출</th>
          <th class="cent" style="width:55px">순서</th>
          <th class="cent" style="width:110px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="9" class="no-data">중도매인이 없습니다.</td></tr>
        <?php else: foreach ($rows as $i => $w):
          $num = $pager['total'] - $pager['offset'] - $i;
        ?>
        <tr>
          <td class="cent text-muted"><?= $num ?></td>
          <td class="cent"><?= e($w['brokcode']) ?></td>
          <td class="cent">
            <span class="badge <?= $w['category'] === '과일' ? 'badge-primary' : 'badge-secondary' ?>">
              <?= e($w['category']) ?>
            </span>
          </td>
          <td class="tbl-ellipsis">
            <a href="<?= BASE_PATH ?>/admin/wholesaler_form.php?id=<?= $w['id'] ?>"><?= e($w['company_name']) ?></a>
          </td>
          <td class="text-muted"><?= e($w['representative'] ?? '') ?></td>
          <td class="text-muted"><?= e($w['phone'] ?? '') ?></td>
          <td class="cent">
            <?= $w['is_active']
                ? '<span class="badge badge-primary">노출</span>'
                : '<span class="badge badge-secondary">숨김</span>' ?>
          </td>
          <td class="cent text-muted"><?= (int)$w['sort_order'] ?></td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <a href="<?= BASE_PATH ?>/admin/wholesaler_form.php?id=<?= $w['id'] ?>"
                 class="btn btn-secondary btn-xs">수정</a>
              <form method="POST" class="del-form" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $w['id'] ?>">
                <button type="submit" class="btn btn-danger btn-xs">삭제</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <?php if ($pager['last_page'] > 1): ?>
    <div class="pagination">
      <?php
      $qs = '';
      if ($keyword)  $qs .= '&q='        . urlencode($keyword);
      if ($category) $qs .= '&category=' . urlencode($category);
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
