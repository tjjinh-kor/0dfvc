<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'unfit';
$_page_title = '부적합농산물 관리';

// ── POST: 저장 / 삭제 ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    try {
        $db = get_db();
        if ($action === 'save') {
            $itemName          = trim($_POST['item_name']          ?? '');
            $producerName      = trim($_POST['producer_name']      ?? '');
            $originArea        = trim($_POST['origin_area']        ?? '');
            $detectedComponent = trim($_POST['detected_component'] ?? '');
            $banStartDate      = trim($_POST['ban_start_date']     ?? '');
            $banEndDate        = trim($_POST['ban_end_date']       ?? '');
            $managementInfo    = trim($_POST['management_info']    ?? '');
            $note              = trim($_POST['note']               ?? '');

            if ($itemName === '') { flash('error', '품목명을 입력해주세요.'); goto redirect; }
            if ($banStartDate === '' || $banEndDate === '') {
                flash('error', '반입금지 시작일과 종료일을 모두 입력해주세요.');
                goto redirect;
            }
            if ($banStartDate > $banEndDate) {
                flash('error', '반입금지 종료일이 시작일보다 빠릅니다.');
                goto redirect;
            }

            if ($id > 0) {
                $db->prepare(
                    'UPDATE unfit_product_notices
                     SET item_name=?, producer_name=?, origin_area=?, detected_component=?,
                         ban_start_date=?, ban_end_date=?, management_info=?, note=?, updated_at=NOW()
                     WHERE id=?'
                )->execute([
                    $itemName, $producerName, $originArea, $detectedComponent ?: null,
                    $banStartDate, $banEndDate,
                    $managementInfo ?: null, $note ?: null, $id
                ]);
                flash('success', '수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO unfit_product_notices
                     (item_name, producer_name, origin_area, detected_component,
                      ban_start_date, ban_end_date, management_info, note)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([
                    $itemName, $producerName, $originArea, $detectedComponent ?: null,
                    $banStartDate, $banEndDate,
                    $managementInfo ?: null, $note ?: null
                ]);
                flash('success', '등록되었습니다.');
            }
        } elseif ($action === 'delete' && $id > 0) {
            $db->prepare('DELETE FROM unfit_product_notices WHERE id=?')->execute([$id]);
            flash('success', '삭제되었습니다.');
        }
    } catch (Throwable $e) {
        flash('error', 'DB 오류: ' . $e->getMessage());
    }

    redirect:
    header('Location: ' . BASE_PATH . '/admin/unfit_form.php');
    exit;
}

// ── GET: 목록 + 수정 폼 데이터 ──────────────────────────────
$editId  = (int)($_GET['edit'] ?? 0);
$editRow = null;
$rows    = [];

try {
    $db   = get_db();
    $rows = $db->query(
        'SELECT * FROM unfit_product_notices ORDER BY ban_start_date DESC, id DESC'
    )->fetchAll();

    if ($editId > 0) {
        $s = $db->prepare('SELECT * FROM unfit_product_notices WHERE id = ?');
        $s->execute([$editId]);
        $editRow = $s->fetch() ?: null;
    }
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

$today = date('Y-m-d');
$f = $editRow ?: [
    'id'                 => 0,
    'item_name'          => '',
    'producer_name'      => '',
    'origin_area'        => '',
    'detected_component' => '',
    'ban_start_date'     => '',
    'ban_end_date'       => '',
    'management_info'    => '',
    'note'               => '',
];

require_once __DIR__ . '/admin_header.php';
?>

<!-- ── 등록/수정 폼 ─────────────────────────────────────── -->
<div class="panel mb-16">
  <div class="panel-head">
    <span class="panel-title"><?= $editRow ? '부적합농산물 수정' : '부적합농산물 등록' ?></span>
    <?php if ($editRow): ?>
      <a href="<?= BASE_PATH ?>/admin/unfit_form.php" class="btn btn-secondary btn-sm">+ 신규 등록</a>
    <?php endif; ?>
  </div>
  <div class="panel-body">
    <form method="POST" action="<?= BASE_PATH ?>/admin/unfit_form.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">

      <div class="form-grid">
        <div class="form-row">
          <label>품목명<span class="req">*</span></label>
          <input type="text" name="item_name"
                 value="<?= e($f['item_name'] ?? '') ?>" maxlength="100"
                 placeholder="예: 딸기" required>
        </div>
        <div class="form-row">
          <label>생산자</label>
          <input type="text" name="producer_name"
                 value="<?= e($f['producer_name'] ?? '') ?>" maxlength="100"
                 placeholder="생산자명">
        </div>
        <div class="form-row">
          <label>산지명</label>
          <input type="text" name="origin_area"
                 value="<?= e($f['origin_area'] ?? '') ?>" maxlength="100"
                 placeholder="예: 충남 논산">
        </div>
        <div class="form-row">
          <label>검출성분</label>
          <input type="text" name="detected_component"
                 value="<?= e($f['detected_component'] ?? '') ?>" maxlength="150"
                 placeholder="예: 사이퍼메트린 0.12mg/kg">
        </div>
        <div class="form-row">
          <label>반입금지 시작일<span class="req">*</span></label>
          <input type="date" name="ban_start_date"
                 value="<?= e($f['ban_start_date'] ?? '') ?>" required>
        </div>
        <div class="form-row">
          <label>반입금지 종료일<span class="req">*</span></label>
          <input type="date" name="ban_end_date"
                 value="<?= e($f['ban_end_date'] ?? '') ?>" required>
        </div>
        <div class="form-row span2">
          <label>영업관리정보 <span style="color:#888;font-weight:400;font-size:12px">(홈페이지 비공개)</span></label>
          <input type="text" name="management_info"
                 value="<?= e($f['management_info'] ?? '') ?>" maxlength="500"
                 placeholder="내부 관리 메모">
        </div>
        <div class="form-row span2">
          <label>비고 <span style="color:#888;font-weight:400;font-size:12px">(홈페이지 비공개)</span></label>
          <input type="text" name="note"
                 value="<?= e($f['note'] ?? '') ?>" maxlength="500"
                 placeholder="기타 참고사항">
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editRow ? '수정 저장' : '등록' ?></button>
        <?php if ($editRow): ?>
          <a href="<?= BASE_PATH ?>/admin/unfit_form.php" class="btn btn-secondary">취소</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- ── 목록 ────────────────────────────────────────────── -->
<div class="panel">
  <div class="panel-head">
    <span class="panel-title">부적합농산물 목록 (<?= count($rows) ?>건)</span>
  </div>
  <div class="panel-body no-pad">
    <div style="overflow-x:auto">
    <table class="adm-table">
      <thead>
        <tr>
          <th class="cent" style="width:50px">번호</th>
          <th style="min-width:90px">품목명</th>
          <th style="width:90px">생산자</th>
          <th style="width:100px">산지명</th>
          <th style="min-width:160px">검출성분</th>
          <th class="cent" style="width:110px">반입금지 시작</th>
          <th class="cent" style="width:110px">반입금지 종료</th>
          <th class="cent" style="width:70px">상태</th>
          <th class="cent" style="width:100px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="9" class="no-data">등록된 부적합농산물이 없습니다.</td></tr>
        <?php else: foreach ($rows as $i => $r):
          $isActive = !empty($r['ban_start_date']) && !empty($r['ban_end_date'])
                      && $today >= $r['ban_start_date'] && $today <= $r['ban_end_date'];
        ?>
        <tr>
          <td class="cent text-muted"><?= count($rows) - $i ?></td>
          <td><strong><?= e($r['item_name']) ?></strong></td>
          <td class="text-muted"><?= e($r['producer_name'] ?? '') ?></td>
          <td class="text-muted"><?= e($r['origin_area'] ?? '') ?></td>
          <td style="font-size:13px"><?= e($r['detected_component'] ?? '') ?></td>
          <td class="cent text-muted"><?= e($r['ban_start_date'] ?? '') ?></td>
          <td class="cent text-muted"><?= e($r['ban_end_date'] ?? '') ?></td>
          <td class="cent">
            <span class="badge <?= $isActive ? 'badge-danger' : 'badge-muted' ?>">
              <?= $isActive ? '공시중' : '종료' ?>
            </span>
          </td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <a href="<?= BASE_PATH ?>/admin/unfit_form.php?edit=<?= $r['id'] ?>"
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
