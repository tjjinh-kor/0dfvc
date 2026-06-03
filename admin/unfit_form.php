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
            $name    = trim($_POST['name']    ?? '');
            $cat     = trim($_POST['category'] ?? '');
            $origin  = trim($_POST['origin']  ?? '');
            $reason  = trim($_POST['reason']  ?? '');
            $result  = trim($_POST['result']  ?? '');
            $pubDate = trim($_POST['pub_date'] ?? '');

            if ($name === '') { flash('error', '품목명을 입력해주세요.'); goto redirect; }

            if ($id > 0) {
                $db->prepare(
                    'UPDATE unfit_produce SET name=?, category=?, origin=?, reason=?, result=?, pub_date=?
                     WHERE id=?'
                )->execute([$name, $cat, $origin, $reason, $result, $pubDate ?: null, $id]);
                flash('success', '수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO unfit_produce (name, category, origin, reason, result, pub_date)
                     VALUES (?, ?, ?, ?, ?, ?)'
                )->execute([$name, $cat, $origin, $reason, $result, $pubDate ?: null]);
                flash('success', '등록되었습니다.');
            }
        } elseif ($action === 'delete' && $id > 0) {
            $db->prepare('DELETE FROM unfit_produce WHERE id=?')->execute([$id]);
            flash('success', '삭제되었습니다.');
        }
    } catch (Throwable $e) {
        flash('error', 'DB 오류: ' . $e->getMessage());
    }

    redirect:
    header('Location: ' . BASE_PATH . '/admin/unfit_form.php');
    exit;
}

// ── GET ───────────────────────────────────────────────────
$editId  = (int)($_GET['edit'] ?? 0);
$editRow = null;
$rows    = [];

try {
    $db   = get_db();
    $rows = $db->query('SELECT * FROM unfit_produce ORDER BY id DESC')->fetchAll();

    if ($editId > 0) {
        $s = $db->prepare('SELECT * FROM unfit_produce WHERE id = ?');
        $s->execute([$editId]);
        $editRow = $s->fetch() ?: null;
    }
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

$f = $editRow ?: ['id'=>0,'name'=>'','category'=>'','origin'=>'','reason'=>'','result'=>'부적합','pub_date'=>''];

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
          <input type="text" name="name" value="<?= e($f['name']) ?>"
                 placeholder="예: 딸기" maxlength="100" required>
        </div>
        <div class="form-row">
          <label>분류</label>
          <select name="category">
            <?php foreach (['','과일','채소','기타'] as $cat): ?>
              <option value="<?= $cat ?>" <?= ($f['category'] ?? '') === $cat ? 'selected':'' ?>>
                <?= $cat ?: '-- 선택 --' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row">
          <label>생산지</label>
          <input type="text" name="origin" value="<?= e($f['origin'] ?? '') ?>"
                 placeholder="예: 충남 논산" maxlength="100">
        </div>
        <div class="form-row">
          <label>검사 결과</label>
          <select name="result">
            <?php foreach (['부적합','주의','적합'] as $r): ?>
              <option value="<?= $r ?>" <?= ($f['result'] ?? '') === $r ? 'selected':'' ?>><?= $r ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row span2">
          <label>부적합 사유</label>
          <input type="text" name="reason" value="<?= e($f['reason'] ?? '') ?>"
                 placeholder="예: 농약 잔류 (사이퍼메트린 기준 초과)" maxlength="500">
        </div>
        <div class="form-row">
          <label>공시일자</label>
          <input type="date" name="pub_date" value="<?= e($f['pub_date'] ?? '') ?>">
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
          <th style="min-width:100px">품목명</th>
          <th class="cent" style="width:70px">분류</th>
          <th style="min-width:110px">생산지</th>
          <th style="min-width:240px">부적합 사유</th>
          <th class="cent" style="width:80px">결과</th>
          <th class="cent" style="width:110px">공시일자</th>
          <th class="cent" style="width:100px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="8" class="no-data">등록된 부적합농산물이 없습니다.</td></tr>
        <?php else: foreach ($rows as $i => $r):
          $resMap = ['부적합' => 'badge-danger', '주의' => 'badge-warning'];
          $resCls = $resMap[$r['result'] ?? ''] ?? 'badge-success';
        ?>
        <tr>
          <td class="cent text-muted"><?= count($rows) - $i ?></td>
          <td><?= e($r['name']) ?></td>
          <td class="cent">
            <?php
            $catCls2 = ['과일' => 'badge-primary', '채소' => 'badge-success'];
            $catCls  = $catCls2[$r['category'] ?? ''] ?? 'badge-muted';
            ?>
            <span class="badge <?= $catCls ?>"><?= e($r['category']) ?></span>
          </td>
          <td class="text-muted"><?= e($r['origin'] ?? '') ?></td>
          <td style="font-size:13px"><?= e($r['reason'] ?? '') ?></td>
          <td class="cent"><span class="badge <?= $resCls ?>"><?= e($r['result'] ?? '') ?></span></td>
          <td class="cent text-muted"><?= $r['pub_date'] ?? '' ?></td>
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
