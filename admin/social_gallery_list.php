<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'social_gallery';
$_page_title = '사회공헌 활동사진 관리';

// ── POST: 삭제 ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        try {
            $db = get_db();
            delete_social_gallery_image($db, $id);
            flash('success', '활동사진이 삭제되었습니다.');
        } catch (Throwable $e) {
            flash('error', '삭제 중 오류가 발생했습니다: ' . $e->getMessage());
        }
    }
    header('Location: ' . BASE_PATH . '/admin/social_gallery_list.php?cat=' . urlencode($_POST['cat'] ?? 'volunteer'));
    exit;
}

// ── GET: 목록 ─────────────────────────────────────────────
$cat     = in_array($_GET['cat'] ?? '', ['sharing']) ? 'sharing' : 'volunteer';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$rows    = [];
$pager   = ['total' => 0, 'page' => 1, 'last_page' => 1];

try {
    $db = get_db();

    $total = (int)$db->prepare('SELECT COUNT(*) FROM social_gallery WHERE category = ?')
                     ->execute([$cat]) && 0;
    $cntStmt = $db->prepare('SELECT COUNT(*) FROM social_gallery WHERE category = ?');
    $cntStmt->execute([$cat]);
    $total = (int)$cntStmt->fetchColumn();
    $pager = pagination_data($total, $page, $perPage);

    $stmt = $db->prepare(
        'SELECT id, category, event_type, title, event_date, image_name, created_at
         FROM social_gallery
         WHERE category = ?
         ORDER BY event_date DESC, sort_order ASC, id DESC
         LIMIT ' . $pager['per_page'] . ' OFFSET ' . $pager['offset']
    );
    $stmt->execute([$cat]);
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

$catLabels      = ['volunteer' => '복지관후원', 'sharing' => '나눔행사'];
$eventTypeLabel = ['kimchi' => '김장나눔', 'jjajang' => '짜장면나눔'];

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">

  <!-- 카테고리 탭 -->
  <div style="display:flex;gap:0;border-bottom:1px solid #e5e9ef;margin-bottom:0">
    <?php foreach ($catLabels as $key => $label): ?>
    <a href="?cat=<?= $key ?>"
       style="padding:10px 22px;font-size:14px;font-weight:600;color:<?= $cat === $key ? 'var(--clr-primary,#1a5c2a)' : '#666' ?>;
              border-bottom:2px solid <?= $cat === $key ? 'var(--clr-primary,#1a5c2a)' : 'transparent' ?>;
              text-decoration:none;white-space:nowrap">
      <?= e($label) ?>
    </a>
    <?php endforeach; ?>
  </div>

  <div class="panel-head" style="margin-top:12px">
    <span class="text-muted" style="font-size:13px">총 <?= number_format($pager['total']) ?>건</span>
    <a href="<?= BASE_PATH ?>/admin/social_gallery_form.php?cat=<?= e($cat) ?>" class="btn btn-primary btn-sm">+ 사진 등록</a>
  </div>

  <div class="panel-body no-pad">
    <table class="adm-table">
      <thead>
        <tr>
          <th class="cent" style="width:50px">번호</th>
          <th class="cent" style="width:72px">사진</th>
          <th>제목</th>
          <?php if ($cat === 'sharing'): ?>
          <th class="cent" style="width:90px">행사구분</th>
          <?php endif; ?>
          <th class="cent" style="width:110px">활동일</th>
          <th class="cent" style="width:110px">등록일</th>
          <th class="cent" style="width:110px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="<?= $cat === 'sharing' ? 7 : 6 ?>" class="no-data">등록된 사진이 없습니다.</td></tr>
        <?php else: foreach ($rows as $i => $row):
          $num = $pager['total'] - $pager['offset'] - $i;
          $thumb = $row['image_name']
              ? '/uploads/social/' . e($row['image_name'])
              : '';
        ?>
        <tr>
          <td class="cent text-muted"><?= $num ?></td>
          <td class="cent">
            <?php if ($thumb): ?>
              <img src="<?= $thumb ?>" alt="" style="width:52px;height:40px;object-fit:cover;border-radius:4px;border:1px solid #e5e9ef">
            <?php else: ?>
              <span style="display:inline-flex;width:52px;height:40px;align-items:center;justify-content:center;background:#f5f7fa;border-radius:4px;border:1px solid #e5e9ef;color:#bbb;font-size:11px">없음</span>
            <?php endif; ?>
          </td>
          <td class="tbl-ellipsis">
            <a href="<?= BASE_PATH ?>/admin/social_gallery_form.php?id=<?= $row['id'] ?>"><?= e($row['title']) ?></a>
          </td>
          <?php if ($cat === 'sharing'): ?>
          <td class="cent text-muted"><?= e($eventTypeLabel[$row['event_type']] ?? '-') ?></td>
          <?php endif; ?>
          <td class="cent text-muted"><?= e($row['event_date']) ?></td>
          <td class="cent text-muted"><?= substr($row['created_at'], 0, 10) ?></td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <a href="<?= BASE_PATH ?>/admin/social_gallery_form.php?id=<?= $row['id'] ?>" class="btn btn-secondary btn-xs">수정</a>
              <form method="POST" class="del-form" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <input type="hidden" name="cat" value="<?= e($cat) ?>">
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
      $p  = $pager['page'];
      $lp = $pager['last_page'];
      $qs = '&cat=' . urlencode($cat);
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

<script>
document.querySelectorAll('.del-form').forEach(function(form) {
  form.addEventListener('submit', function(e) {
    if (!confirm('이 활동사진을 삭제하시겠습니까?\n이미지 파일도 함께 삭제됩니다.')) {
      e.preventDefault();
    }
  });
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
