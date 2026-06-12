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
            $shipmentDate   = trim($_POST['shipment_date']   ?? '');
            $category       = trim($_POST['category']        ?? '');
            $producerName   = trim($_POST['producer_name']   ?? '');
            $productName    = trim($_POST['product_name']    ?? '');
            $note           = trim($_POST['note']            ?? '');
            $managementInfo = trim($_POST['management_info'] ?? '');
            $isPublished    = isset($_POST['is_published']) ? 1 : 0;

            if ($productName === '') { flash('error', '상품명을 입력해주세요.'); goto redirect; }

            if ($id > 0) {
                $db->prepare(
                    'UPDATE unclaimed_product_notices
                     SET shipment_date=?, category=?, producer_name=?, product_name=?,
                         note=?, management_info=?, is_published=?, updated_at=NOW()
                     WHERE id=?'
                )->execute([
                    $shipmentDate ?: null, $category, $producerName, $productName,
                    $note ?: null, $managementInfo ?: null, $isPublished, $id
                ]);
                flash('success', '수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO unclaimed_product_notices
                     (shipment_date, category, producer_name, product_name, note, management_info, is_published)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                )->execute([
                    $shipmentDate ?: null, $category, $producerName, $productName,
                    $note ?: null, $managementInfo ?: null, $isPublished
                ]);
                flash('success', '등록되었습니다.');
            }
        } elseif ($action === 'delete' && $id > 0) {
            $db->prepare('DELETE FROM unclaimed_product_notices WHERE id=?')->execute([$id]);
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
    $rows = $db->query(
        'SELECT * FROM unclaimed_product_notices ORDER BY shipment_date DESC, id DESC'
    )->fetchAll();

    if ($editId > 0) {
        $s = $db->prepare('SELECT * FROM unclaimed_product_notices WHERE id = ?');
        $s->execute([$editId]);
        $editRow = $s->fetch() ?: null;
    }
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

$f = $editRow ?: [
    'id'              => 0,
    'shipment_date'   => '',
    'category'        => '',
    'producer_name'   => '',
    'product_name'    => '',
    'note'            => '',
    'management_info' => '',
    'is_published'    => 1,
];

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
        <div class="form-row">
          <label>출하일자</label>
          <input type="date" name="shipment_date"
                 value="<?= e($f['shipment_date'] ?? '') ?>">
        </div>
        <div class="form-row">
          <label>과채구분</label>
          <select name="category">
            <option value="">-- 선택 --</option>
            <?php foreach (['과일','채소'] as $cat): ?>
              <option value="<?= $cat ?>" <?= ($f['category'] ?? '') === $cat ? 'selected':'' ?>>
                <?= $cat ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row">
          <label>생산자</label>
          <input type="text" name="producer_name"
                 value="<?= e($f['producer_name'] ?? '') ?>" maxlength="100"
                 placeholder="생산자명">
        </div>
        <div class="form-row">
          <label>상품명<span class="req">*</span></label>
          <input type="text" name="product_name"
                 value="<?= e($f['product_name'] ?? '') ?>" maxlength="150"
                 placeholder="예: 사과(후지) 10kg" required>
        </div>
        <div class="form-row span2">
          <label>비고</label>
          <input type="text" name="note"
                 value="<?= e($f['note'] ?? '') ?>" maxlength="500"
                 placeholder="기타 전달사항">
        </div>
        <div class="form-row span2">
          <label>영업관리정보 <span style="color:#888;font-weight:400;font-size:12px">(홈페이지 비공개)</span></label>
          <input type="text" name="management_info"
                 value="<?= e($f['management_info'] ?? '') ?>" maxlength="500"
                 placeholder="내부 관리 메모 (공개 화면에 표시되지 않습니다)">
        </div>
        <div class="form-row span2">
          <label>홈페이지 게시</label>
          <label style="font-weight:normal; cursor:pointer; display:flex; align-items:center; gap:6px">
            <input type="checkbox" name="is_published" value="1"
                   <?= (int)($f['is_published'] ?? 1) ? 'checked' : '' ?>>
            게시함 (체크 해제 시 홈페이지에 노출되지 않습니다)
          </label>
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
          <th class="cent" style="width:100px">출하일자</th>
          <th class="cent" style="width:65px">과채구분</th>
          <th style="width:100px">생산자</th>
          <th>상품명</th>
          <th style="width:130px">비고</th>
          <th style="width:150px">영업관리정보</th>
          <th class="cent" style="width:60px">게시</th>
          <th class="cent" style="width:100px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="9" class="no-data">등록된 미수령상품이 없습니다.</td></tr>
        <?php else: foreach ($rows as $i => $r): ?>
        <tr>
          <td class="cent text-muted"><?= count($rows) - $i ?></td>
          <td class="cent text-muted"><?= e($r['shipment_date'] ?? '') ?></td>
          <td class="cent"><?= e($r['category'] ?? '') ?></td>
          <td><?= e($r['producer_name'] ?? '') ?></td>
          <td><?= e($r['product_name']) ?></td>
          <td class="text-muted" style="font-size:12.5px"><?= e($r['note'] ?? '') ?></td>
          <td class="text-muted" style="font-size:12.5px"><?= e($r['management_info'] ?? '') ?></td>
          <td class="cent">
            <span class="badge <?= (int)$r['is_published'] ? 'badge-success' : 'badge-muted' ?>">
              <?= (int)$r['is_published'] ? '게시' : '비공개' ?>
            </span>
          </td>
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
