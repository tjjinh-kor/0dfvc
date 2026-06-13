<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'prices';
$_page_title = '시세 데이터 관리';

/*
 * 실제 prices 테이블 컬럼:
 *   id, category, divi_name, sect_name, weight,
 *   max_price, min_price, avg_price, kg_price,
 *   qty, amt, recorded_at, created_at
 */

// ── POST: 저장 / 삭제 ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    try {
        $db = get_db();

        if ($action === 'save') {
            $category   = trim($_POST['category']   ?? '');
            $diviName   = trim($_POST['divi_name']  ?? '');
            $sectName   = trim($_POST['sect_name']  ?? '');
            $weight     = (float)($_POST['weight']    ?? 0);
            $maxPrice   = max(0, (int)($_POST['max_price']  ?? 0));
            $minPrice   = max(0, (int)($_POST['min_price']  ?? 0));
            $avgPrice   = max(0, (int)($_POST['avg_price']  ?? 0));
            $kgPrice    = max(0, (int)($_POST['kg_price']   ?? 0));
            $qty        = max(0, (int)($_POST['qty']        ?? 0));
            $amt        = max(0, (int)($_POST['amt']        ?? 0));
            $recordedAt = trim($_POST['recorded_at'] ?? '');

            if ($diviName === '') {
                flash('error', '품목명(대)을 입력해주세요.');
                goto redirect;
            }
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $recordedAt)) {
                flash('error', '기준일 형식이 올바르지 않습니다.');
                goto redirect;
            }

            if ($id > 0) {
                $db->prepare(
                    'UPDATE prices
                     SET category=?, divi_name=?, sect_name=?, weight=?,
                         max_price=?, min_price=?, avg_price=?, kg_price=?,
                         qty=?, amt=?, recorded_at=?
                     WHERE id=?'
                )->execute([
                    $category, $diviName, $sectName, $weight,
                    $maxPrice, $minPrice, $avgPrice, $kgPrice,
                    $qty, $amt, $recordedAt, $id,
                ]);
                flash('success', '수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO prices
                     (category, divi_name, sect_name, weight,
                      max_price, min_price, avg_price, kg_price,
                      qty, amt, recorded_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([
                    $category, $diviName, $sectName, $weight,
                    $maxPrice, $minPrice, $avgPrice, $kgPrice,
                    $qty, $amt, $recordedAt,
                ]);
                flash('success', '등록되었습니다.');
            }

        } elseif ($action === 'delete' && $id > 0) {
            $db->prepare('DELETE FROM prices WHERE id=?')->execute([$id]);
            flash('success', '삭제되었습니다.');
        }

    } catch (Throwable $e) {
        flash('error', 'DB 오류: ' . $e->getMessage());
    }

    redirect:
    $date = $_POST['_date'] ?? date('Y-m-d');
    header('Location: ' . BASE_PATH . '/admin/prices_form.php?date=' . urlencode($date));
    exit;
}

// ── GET: 날짜별 목록 + 수정 폼 ──────────────────────────────
$selDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'] ?? '')
    ? $_GET['date'] : date('Y-m-d');
$editId  = (int)($_GET['edit'] ?? 0);
$editRow = null;
$rows    = [];

try {
    $db = get_db();

    $stmt = $db->prepare(
        'SELECT * FROM prices
         WHERE DATE(recorded_at) = ?
         ORDER BY category, divi_name, sect_name, weight'
    );
    $stmt->execute([$selDate]);
    $rows = $stmt->fetchAll();

    if ($editId > 0) {
        $s = $db->prepare('SELECT * FROM prices WHERE id = ?');
        $s->execute([$editId]);
        $editRow = $s->fetch() ?: null;
    }
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

$f = $editRow ?: [
    'id' => 0, 'category' => '', 'divi_name' => '', 'sect_name' => '',
    'weight' => 0, 'max_price' => 0, 'min_price' => 0, 'avg_price' => 0,
    'kg_price' => 0, 'qty' => 0, 'amt' => 0, 'recorded_at' => $selDate,
];

require_once __DIR__ . '/admin_header.php';
?>

<!-- ── 날짜 선택 ────────────────────────────────────────── -->
<div class="panel mb-16">
  <div class="panel-head">
    <form class="filter-bar" method="GET" action="<?= BASE_PATH ?>/admin/prices_form.php">
      <label style="font-weight:700;font-size:13px">조회 기준일</label>
      <input type="date" name="date" value="<?= e($selDate) ?>">
      <button type="submit" class="btn btn-secondary btn-sm">조회</button>
    </form>
    <span class="text-muted" style="font-size:13px"><?= e($selDate) ?> 시세 <?= count($rows) ?>건</span>
  </div>
</div>

<!-- ── 등록/수정 폼 ─────────────────────────────────────── -->
<div class="panel mb-16">
  <div class="panel-head">
    <span class="panel-title"><?= $editRow ? '시세 데이터 수정' : '시세 데이터 등록' ?></span>
    <?php if ($editRow): ?>
      <a href="<?= BASE_PATH ?>/admin/prices_form.php?date=<?= urlencode($selDate) ?>"
         class="btn btn-secondary btn-sm">+ 신규 등록</a>
    <?php endif; ?>
  </div>
  <div class="panel-body">
    <form method="POST" action="<?= BASE_PATH ?>/admin/prices_form.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action"  value="save">
      <input type="hidden" name="id"      value="<?= (int)$f['id'] ?>">
      <input type="hidden" name="_date"   value="<?= e($selDate) ?>">

      <div class="form-grid">

        <!-- 분류 -->
        <div class="form-row">
          <label>분류</label>
          <select name="category">
            <?php foreach (['', '과일', '채소', '기타'] as $cat): ?>
              <option value="<?= $cat ?>" <?= ($f['category'] ?? '') === $cat ? 'selected' : '' ?>>
                <?= $cat ?: '-- 선택 --' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- 품목명(대) -->
        <div class="form-row">
          <label>품목명(대)<span class="req">*</span></label>
          <input type="text" name="divi_name" value="<?= e($f['divi_name']) ?>"
                 placeholder="예: 감귤" maxlength="50" required>
        </div>

        <!-- 품목명(소) -->
        <div class="form-row">
          <label>품목명(소)</label>
          <input type="text" name="sect_name" value="<?= e($f['sect_name']) ?>"
                 placeholder="예: 만다린" maxlength="50">
        </div>

        <!-- 중량 -->
        <div class="form-row">
          <label>중량 (kg)</label>
          <input type="number" name="weight" value="<?= (float)$f['weight'] ?>"
                 min="0" step="0.1" style="width:100px">
        </div>

        <!-- 기준일 -->
        <div class="form-row">
          <label>기준일<span class="req">*</span></label>
          <input type="date" name="recorded_at" value="<?= e($f['recorded_at'] ?? $selDate) ?>" required>
        </div>

        <!-- 최고가 -->
        <div class="form-row">
          <label>최고가 (원/단)</label>
          <input type="number" name="max_price" value="<?= (int)($f['max_price'] ?? 0) ?>"
                 min="0" step="1">
        </div>

        <!-- 최저가 -->
        <div class="form-row">
          <label>최저가 (원/단)</label>
          <input type="number" name="min_price" value="<?= (int)($f['min_price'] ?? 0) ?>"
                 min="0" step="1">
        </div>

        <!-- 평균단가 -->
        <div class="form-row">
          <label>평균단가 (원/단)</label>
          <input type="number" name="avg_price" value="<?= (int)($f['avg_price'] ?? 0) ?>"
                 min="0" step="1">
        </div>

        <!-- KG평균단가 -->
        <div class="form-row">
          <label>KG평균단가 (원)</label>
          <input type="number" name="kg_price" value="<?= (int)($f['kg_price'] ?? 0) ?>"
                 min="0" step="1">
        </div>

        <!-- 반입수량 -->
        <div class="form-row">
          <label>반입수량</label>
          <input type="number" name="qty" value="<?= (int)($f['qty'] ?? 0) ?>"
                 min="0">
        </div>

        <!-- 반입금액 -->
        <div class="form-row">
          <label>반입금액 (원)</label>
          <input type="number" name="amt" value="<?= (int)($f['amt'] ?? 0) ?>"
                 min="0">
        </div>

      </div><!-- /.form-grid -->

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editRow ? '수정 저장' : '등록' ?></button>
        <?php if ($editRow): ?>
          <a href="<?= BASE_PATH ?>/admin/prices_form.php?date=<?= urlencode($selDate) ?>"
             class="btn btn-secondary">취소</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- ── 목록 ────────────────────────────────────────────── -->
<div class="panel">
  <div class="panel-head">
    <span class="panel-title"><?= e($selDate) ?> 시세 목록</span>
  </div>
  <div class="panel-body no-pad">
    <div style="overflow-x:auto">
    <table class="adm-table">
      <thead>
        <tr>
          <th class="cent" style="width:60px">분류</th>
          <th style="width:110px">품목명(대)</th>
          <th style="width:110px">품목명(소)</th>
          <th class="cent" style="width:65px">중량</th>
          <th class="cent" style="width:90px">최고가</th>
          <th class="cent" style="width:90px">평균단가</th>
          <th class="cent" style="width:90px">최저가</th>
          <th class="cent" style="width:90px">KG단가</th>
          <th class="cent" style="width:80px">반입수량</th>
          <th class="cent" style="width:100px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="10" class="no-data">
          <?= e($selDate) ?> 기준 시세 데이터가 없습니다.
        </td></tr>
        <?php else:
          $catMap = ['과일' => 'badge-primary', '채소' => 'badge-secondary'];
          foreach ($rows as $r):
            $catCls = $catMap[$r['category']] ?? 'badge-muted';
        ?>
        <tr>
          <td class="cent">
            <span class="badge <?= $catCls ?>"><?= e($r['category']) ?></span>
          </td>
          <td><?= e($r['divi_name']) ?></td>
          <td class="text-muted"><?= e($r['sect_name'] ?? '') ?></td>
          <td class="cent text-muted"><?= (float)$r['weight'] ?>kg</td>
          <td class="cent"><?= number_format((int)$r['max_price']) ?>원</td>
          <td class="cent" style="font-weight:700"><?= number_format((int)$r['avg_price']) ?>원</td>
          <td class="cent text-muted"><?= number_format((int)$r['min_price']) ?>원</td>
          <td class="cent text-muted"><?= number_format((int)$r['kg_price']) ?>원</td>
          <td class="cent text-muted"><?= number_format((int)$r['qty']) ?></td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <a href="<?= BASE_PATH ?>/admin/prices_form.php?date=<?= urlencode($selDate) ?>&edit=<?= $r['id'] ?>"
                 class="btn btn-secondary btn-xs">수정</a>
              <form method="POST" class="del-form" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"     value="<?= $r['id'] ?>">
                <input type="hidden" name="_date"  value="<?= e($selDate) ?>">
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
