<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'prices';
$_page_title = '시세 데이터 관리';

// ── POST: 저장 / 삭제 ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    try {
        $db = get_db();
        if ($action === 'save') {
            $category       = trim($_POST['category']        ?? '');
            $itemName       = trim($_POST['item_name']       ?? '');
            $unit           = trim($_POST['unit']            ?? '');
            $todayPrice     = max(0, (int)($_POST['today_price']      ?? 0));
            $yesterdayPrice = max(0, (int)($_POST['yesterday_price']  ?? 0));
            $weekAgoPrice   = max(0, (int)($_POST['week_ago_price']   ?? 0));
            $recordedAt     = trim($_POST['recorded_at']     ?? '');

            if ($itemName === '') { flash('error', '품목명을 입력해주세요.'); goto redirect; }
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $recordedAt)) {
                flash('error', '기준일 형식이 올바르지 않습니다.'); goto redirect;
            }

            if ($id > 0) {
                $db->prepare(
                    'UPDATE prices SET category=?, item_name=?, unit=?,
                     today_price=?, yesterday_price=?, week_ago_price=?, recorded_at=?, updated_at=NOW()
                     WHERE id=?'
                )->execute([$category, $itemName, $unit,
                            $todayPrice, $yesterdayPrice, $weekAgoPrice, $recordedAt, $id]);
                flash('success', '수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO prices (category, item_name, unit,
                     today_price, yesterday_price, week_ago_price, recorded_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                )->execute([$category, $itemName, $unit,
                            $todayPrice, $yesterdayPrice, $weekAgoPrice, $recordedAt]);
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
$selDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'] ?? '') ? $_GET['date'] : date('Y-m-d');
$editId  = (int)($_GET['edit'] ?? 0);
$editRow = null;
$rows    = [];

try {
    $db  = get_db();
    $stmt = $db->prepare(
        'SELECT * FROM prices WHERE recorded_at = ? ORDER BY category, item_name'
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
    'id' => 0, 'category' => '', 'item_name' => '', 'unit' => '',
    'today_price' => 0, 'yesterday_price' => 0, 'week_ago_price' => 0,
    'recorded_at' => $selDate,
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
      <a href="<?= BASE_PATH ?>/admin/prices_form.php?date=<?= urlencode($selDate) ?>" class="btn btn-secondary btn-sm">+ 신규 등록</a>
    <?php endif; ?>
  </div>
  <div class="panel-body">
    <form method="POST" action="<?= BASE_PATH ?>/admin/prices_form.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
      <input type="hidden" name="_date" value="<?= e($selDate) ?>">

      <div class="form-grid">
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
          <label>품목명<span class="req">*</span></label>
          <input type="text" name="item_name" value="<?= e($f['item_name']) ?>"
                 placeholder="예: 사과 (후지)" maxlength="100" required>
        </div>
        <div class="form-row">
          <label>단위</label>
          <input type="text" name="unit" value="<?= e($f['unit']) ?>"
                 placeholder="예: 10kg" maxlength="20">
        </div>
        <div class="form-row">
          <label>기준일<span class="req">*</span></label>
          <input type="date" name="recorded_at" value="<?= e($f['recorded_at'] ?? $selDate) ?>" required>
        </div>
        <div class="form-row">
          <label>금일 시세 (원)</label>
          <input type="number" name="today_price" value="<?= (int)($f['today_price'] ?? 0) ?>" min="0" step="100">
        </div>
        <div class="form-row">
          <label>전일 시세 (원)</label>
          <input type="number" name="yesterday_price" value="<?= (int)($f['yesterday_price'] ?? 0) ?>" min="0" step="100">
        </div>
        <div class="form-row">
          <label>전주 시세 (원)</label>
          <input type="number" name="week_ago_price" value="<?= (int)($f['week_ago_price'] ?? 0) ?>" min="0" step="100">
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editRow ? '수정 저장' : '등록' ?></button>
        <?php if ($editRow): ?>
          <a href="<?= BASE_PATH ?>/admin/prices_form.php?date=<?= urlencode($selDate) ?>" class="btn btn-secondary">취소</a>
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
          <th class="cent" style="width:70px">분류</th>
          <th>품목명</th>
          <th class="cent" style="width:70px">단위</th>
          <th class="cent" style="width:110px">금일 시세</th>
          <th class="cent" style="width:110px">전일 시세</th>
          <th class="cent" style="width:110px">전주 시세</th>
          <th class="cent" style="width:70px">등락</th>
          <th class="cent" style="width:100px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="8" class="no-data">
          <?= e($selDate) ?> 기준 시세 데이터가 없습니다.
        </td></tr>
        <?php else: foreach ($rows as $r):
          $change = $r['yesterday_price'] > 0
            ? round(($r['today_price'] - $r['yesterday_price']) / $r['yesterday_price'] * 100, 1)
            : 0;
          $chgCls = $change > 0 ? 'text-danger' : ($change < 0 ? '' : 'text-muted');
          $arrow  = $change > 0 ? '▲' : ($change < 0 ? '▼' : '–');
          $catMap = ['과일' => 'badge-primary', '채소' => 'badge-success'];
          $catCls = $catMap[$r['category']] ?? 'badge-muted';
        ?>
        <tr>
          <td class="cent">
            <span class="badge <?= $catCls ?>"><?= e($r['category']) ?></span>
          </td>
          <td><?= e($r['item_name']) ?></td>
          <td class="cent text-muted"><?= e($r['unit']) ?></td>
          <td class="cent" style="font-weight:700"><?= number_format($r['today_price']) ?>원</td>
          <td class="cent text-muted"><?= number_format($r['yesterday_price']) ?>원</td>
          <td class="cent text-muted"><?= number_format($r['week_ago_price']) ?>원</td>
          <td class="cent <?= $chgCls ?>" style="font-weight:700; font-size:12.5px">
            <?= $arrow ?><?= $change != 0 ? abs($change) . '%' : '' ?>
          </td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <a href="<?= BASE_PATH ?>/admin/prices_form.php?date=<?= urlencode($selDate) ?>&edit=<?= $r['id'] ?>"
                 class="btn btn-secondary btn-xs">수정</a>
              <form method="POST" class="del-form" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <input type="hidden" name="_date" value="<?= e($selDate) ?>">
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
