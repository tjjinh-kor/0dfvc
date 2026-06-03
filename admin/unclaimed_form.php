<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'unclaimed';
$_page_title = '미수령상품 관리';

// ── POST: 저장 / 삭제 ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    try {
        $db = get_db();
        if ($action === 'save') {
            $product      = trim($_POST['product']      ?? '');
            $category     = trim($_POST['category']     ?? '');
            $auctionDate  = trim($_POST['auction_date'] ?? '');
            $deadline     = trim($_POST['deadline']     ?? '');
            $amount       = (int)($_POST['amount']      ?? 0);
            $manager      = trim($_POST['manager']      ?? '');

            if ($product === '') { flash('error', '상품명을 입력해주세요.'); goto redirect; }

            if ($id > 0) {
                $db->prepare(
                    'UPDATE unclaimed SET product=?, category=?, auction_date=?, deadline=?, amount=?, manager=?
                     WHERE id=?'
                )->execute([$product, $category, $auctionDate ?: null, $deadline ?: null, $amount, $manager, $id]);
                flash('success', '수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO unclaimed (product, category, auction_date, deadline, amount, manager)
                     VALUES (?, ?, ?, ?, ?, ?)'
                )->execute([$product, $category, $auctionDate ?: null, $deadline ?: null, $amount, $manager]);
                flash('success', '등록되었습니다.');
            }
        } elseif ($action === 'delete' && $id > 0) {
            $db->prepare('DELETE FROM unclaimed WHERE id=?')->execute([$id]);
            flash('success', '삭제되었습니다.');
        }
    } catch (Throwable $e) {
        flash('error', 'DB 오류: ' . $e->getMessage());
    }

    redirect:
    header('Location: ' . BASE_PATH . '/admin/unclaimed_form.php');
    exit;
}

// ── GET: 목록 + 수정 폼 데이터 ──────────────────────────────
$editId  = (int)($_GET['edit'] ?? 0);
$editRow = null;
$rows    = [];

try {
    $db   = get_db();
    $rows = $db->query('SELECT * FROM unclaimed ORDER BY id DESC')->fetchAll();

    if ($editId > 0) {
        $s = $db->prepare('SELECT * FROM unclaimed WHERE id = ?');
        $s->execute([$editId]);
        $editRow = $s->fetch() ?: null;
    }
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

$f = $editRow ?: ['id'=>0,'product'=>'','category'=>'','auction_date'=>'','deadline'=>'','amount'=>'','manager'=>''];

require_once __DIR__ . '/admin_header.php';
?>

<!-- ── 등록/수정 폼 ─────────────────────────────────────── -->
<div class="panel mb-16">
  <div class="panel-head">
    <span class="panel-title"><?= $editRow ? '미수령상품 수정' : '미수령상품 등록' ?></span>
    <?php if ($editRow): ?>
      <a href="<?= BASE_PATH ?>/admin/unclaimed_form.php" class="btn btn-secondary btn-sm">+ 신규 등록</a>
    <?php endif; ?>
  </div>
  <div class="panel-body">
    <form method="POST" action="<?= BASE_PATH ?>/admin/unclaimed_form.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">

      <div class="form-grid">
        <div class="form-row span2">
          <label>상품명<span class="req">*</span></label>
          <input type="text" name="product" value="<?= e($f['product']) ?>"
                 placeholder="예: 사과 (후지) 10kg×50" maxlength="200" required>
        </div>
        <div class="form-row">
          <label>품목</label>
          <select name="category">
            <?php foreach (['','과일','채소','기타'] as $cat): ?>
              <option value="<?= $cat ?>" <?= $f['category'] === $cat ? 'selected':'' ?>>
                <?= $cat ?: '-- 선택 --' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row">
          <label>담당자</label>
          <input type="text" name="manager" value="<?= e($f['manager']) ?>" maxlength="50">
        </div>
        <div class="form-row">
          <label>낙찰일</label>
          <input type="date" name="auction_date"
                 value="<?= e($f['auction_date'] ?? '') ?>">
        </div>
        <div class="form-row">
          <label>수령기한</label>
          <input type="date" name="deadline"
                 value="<?= e($f['deadline'] ?? '') ?>">
        </div>
        <div class="form-row span2">
          <label>금액 (원)</label>
          <input type="number" name="amount" value="<?= (int)($f['amount'] ?? 0) ?>"
                 min="0" step="1000" placeholder="0">
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editRow ? '수정 저장' : '등록' ?></button>
        <?php if ($editRow): ?>
          <a href="<?= BASE_PATH ?>/admin/unclaimed_form.php" class="btn btn-secondary">취소</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- ── 목록 ────────────────────────────────────────────── -->
<div class="panel">
  <div class="panel-head">
    <span class="panel-title">미수령상품 목록 (<?= count($rows) ?>건)</span>
  </div>
  <div class="panel-body no-pad">
    <div style="overflow-x:auto">
    <table class="adm-table">
      <thead>
        <tr>
          <th class="cent" style="width:50px">번호</th>
          <th>상품명</th>
          <th class="cent" style="width:70px">품목</th>
          <th class="cent" style="width:110px">낙찰일</th>
          <th class="cent" style="width:110px">수령기한</th>
          <th class="cent" style="width:110px">금액</th>
          <th class="cent" style="width:80px">담당자</th>
          <th class="cent" style="width:100px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="8" class="no-data">등록된 미수령상품이 없습니다.</td></tr>
        <?php else:
          $today = new DateTime();
          foreach ($rows as $i => $r):
            $deadlineDt  = !empty($r['deadline']) ? new DateTime($r['deadline']) : null;
            $isNear      = $deadlineDt && $deadlineDt >= $today
                           && ($deadlineDt->diff($today)->days <= 7);
            $isOver      = $deadlineDt && $deadlineDt < $today;
        ?>
        <tr>
          <td class="cent text-muted"><?= count($rows) - $i ?></td>
          <td><?= e($r['product']) ?></td>
          <td class="cent"><?= e($r['category']) ?></td>
          <td class="cent text-muted"><?= $r['auction_date'] ?? '' ?></td>
          <td class="cent <?= $isNear ? 'text-danger' : ($isOver ? 'text-muted' : '') ?>">
            <?= $r['deadline'] ?? '' ?>
            <?php if ($isOver): ?><small> (초과)</small><?php elseif ($isNear): ?><small> (임박)</small><?php endif; ?>
          </td>
          <td class="cent"><?= $r['amount'] ? number_format($r['amount']) . '원' : '-' ?></td>
          <td class="cent text-muted"><?= e($r['manager']) ?></td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <a href="<?= BASE_PATH ?>/admin/unclaimed_form.php?edit=<?= $r['id'] ?>"
                 class="btn btn-secondary btn-xs">수정</a>
              <form method="POST" class="del-form" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button type="submit" class="btn btn-danger btn-xs">삭제</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
