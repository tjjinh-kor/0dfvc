<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'contact';
$_page_title = '문의 관리';

// ── POST: 읽음 토글 / 삭제 ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    try {
        $db = get_db();
        if ($action === 'toggle_read' && $id > 0) {
            $db->prepare(
                'UPDATE contact_inquiry
                 SET is_read = 1 - is_read,
                     read_at = CASE WHEN is_read = 0 THEN NOW() ELSE NULL END
                 WHERE id = ?'
            )->execute([$id]);
        } elseif ($action === 'delete' && $id > 0) {
            $db->prepare('DELETE FROM contact_inquiry WHERE id = ?')->execute([$id]);
            flash('success', '문의가 삭제되었습니다.');
        }
    } catch (Throwable $e) {
        flash('error', 'DB 오류: ' . $e->getMessage());
    }

    // PRG — 현재 필터 유지
    $qs = http_build_query(array_filter([
        'page'   => $_POST['_page'] ?? '',
        'filter' => $_POST['_filter'] ?? '',
        'q'      => $_POST['_q'] ?? '',
    ]));
    header('Location: ' . BASE_PATH . '/admin/contact_list.php' . ($qs ? '?' . $qs : ''));
    exit;
}

// ── GET: 목록 ─────────────────────────────────────────────
$page    = max(1, (int)($_GET['page']   ?? 1));
$filter  = $_GET['filter'] ?? '';   // '' | 'unread' | 'read'
$keyword = trim($_GET['q'] ?? '');
$viewId  = (int)($_GET['view'] ?? 0);
$perPage = 20;

$rows  = [];
$pager = ['total' => 0, 'page' => 1, 'last_page' => 1, 'offset' => 0];
$viewRow = null;

try {
    $db     = get_db();
    $wheres = [];
    $params = [];

    if ($filter === 'unread') { $wheres[] = 'is_read = 0'; }
    if ($filter === 'read')   { $wheres[] = 'is_read = 1'; }
    if ($keyword !== '') {
        $wheres[]    = '(name LIKE :kw OR subject LIKE :kw)';
        $params[':kw'] = '%' . $keyword . '%';
    }
    $where = $wheres ? 'WHERE ' . implode(' AND ', $wheres) : '';

    $stmt = $db->prepare("SELECT COUNT(*) FROM contact_inquiry {$where}");
    $stmt->execute($params);
    $total = (int)$stmt->fetchColumn();
    $pager = pagination_data($total, $page, $perPage);

    $stmt2 = $db->prepare(
        "SELECT id, name, email, phone, subject, is_read, created_at
         FROM contact_inquiry {$where}
         ORDER BY created_at DESC
         LIMIT {$pager['per_page']} OFFSET {$pager['offset']}"
    );
    $stmt2->execute($params);
    $rows = $stmt2->fetchAll();

    // 상세 보기
    if ($viewId > 0) {
        $s = $db->prepare('SELECT * FROM contact_inquiry WHERE id = ?');
        $s->execute([$viewId]);
        $viewRow = $s->fetch() ?: null;
        // 읽음 처리 (read_at 함께 기록)
        if ($viewRow && !$viewRow['is_read']) {
            $db->prepare(
                'UPDATE contact_inquiry SET is_read = 1, read_at = NOW() WHERE id = ?'
            )->execute([$viewId]);
            $viewRow['is_read'] = 1;
            $viewRow['read_at'] = date('Y-m-d H:i:s');
        }
    }

} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

$qs_base = http_build_query(array_filter(compact('filter', 'keyword') + ['q' => $keyword]));

require_once __DIR__ . '/admin_header.php';
?>

<?php if ($viewRow): ?>
<!-- 상세 보기 패널 -->
<div class="panel mb-16">
  <div class="panel-head">
    <span class="panel-title">문의 상세 #<?= $viewRow['id'] ?></span>
    <a href="<?= BASE_PATH ?>/admin/contact_list.php?<?= e($qs_base) ?>" class="btn btn-secondary btn-sm">← 목록으로</a>
  </div>
  <div class="panel-body">
    <table class="adm-table" style="margin-bottom:20px">
      <tr><th style="width:100px">이름</th><td><?= e($viewRow['name']) ?></td>
          <th style="width:100px">이메일</th><td><?= e($viewRow['email']) ?></td></tr>
      <tr><th>연락처</th><td><?= e($viewRow['phone'] ?? '') ?></td>
          <th>접수일</th><td><?= $viewRow['created_at'] ?></td></tr>
      <tr><th>제목</th><td colspan="3"><strong><?= e($viewRow['subject']) ?></strong></td></tr>
    </table>
    <div style="background:#f8f9fa; border:1px solid var(--border); border-radius:4px; padding:16px 18px;
                white-space:pre-wrap; font-size:14px; line-height:1.75; min-height:120px"><?= e($viewRow['content']) ?></div>
    <div class="form-actions" style="margin-top:16px">
      <form method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="toggle_read">
        <input type="hidden" name="id" value="<?= $viewRow['id'] ?>">
        <input type="hidden" name="_filter" value="<?= e($filter) ?>">
        <input type="hidden" name="_q" value="<?= e($keyword) ?>">
        <button type="submit" class="btn btn-secondary btn-sm">
          <?= $viewRow['is_read'] ? '미읽음으로 변경' : '읽음으로 변경' ?>
        </button>
      </form>
      <form method="POST" class="del-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= $viewRow['id'] ?>">
        <input type="hidden" name="_filter" value="<?= e($filter) ?>">
        <input type="hidden" name="_q" value="<?= e($keyword) ?>">
        <button type="submit" class="btn btn-danger btn-sm">삭제</button>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- 목록 패널 -->
<div class="panel">
  <div class="panel-head">
    <form class="filter-bar" method="GET" action="<?= BASE_PATH ?>/admin/contact_list.php">
      <select name="filter" style="width:110px" onchange="this.form.submit()">
        <option value=""     <?= $filter === ''       ? 'selected' : '' ?>>전체</option>
        <option value="unread" <?= $filter === 'unread' ? 'selected' : '' ?>>미읽음</option>
        <option value="read"   <?= $filter === 'read'   ? 'selected' : '' ?>>읽음</option>
      </select>
      <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="이름·제목 검색" style="width:200px">
      <button type="submit" class="btn btn-secondary btn-sm">검색</button>
      <?php if ($filter || $keyword): ?>
        <a href="<?= BASE_PATH ?>/admin/contact_list.php" class="btn btn-link btn-sm">초기화</a>
      <?php endif; ?>
    </form>
    <span class="text-muted" style="font-size:13px">전체 <?= $pager['total'] ?>건</span>
  </div>

  <div class="panel-body no-pad">
    <table class="adm-table">
      <thead>
        <tr>
          <th class="cent" style="width:50px">번호</th>
          <th style="width:90px">이름</th>
          <th>제목</th>
          <th style="width:170px">이메일</th>
          <th class="cent" style="width:120px">접수일</th>
          <th class="cent" style="width:70px">상태</th>
          <th class="cent" style="width:90px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="7" class="no-data">문의가 없습니다.</td></tr>
        <?php else: foreach ($rows as $i => $c):
          $num = $pager['total'] - $pager['offset'] - $i;
        ?>
        <tr style="<?= !$c['is_read'] ? 'font-weight:600' : '' ?>">
          <td class="cent text-muted"><?= $num ?></td>
          <td>
            <?php if (!$c['is_read']): ?><span class="read-badge"></span><?php endif; ?>
            <?= e($c['name']) ?>
          </td>
          <td class="tbl-ellipsis">
            <a href="<?= BASE_PATH ?>/admin/contact_list.php?view=<?= $c['id'] ?>&<?= e($qs_base) ?>">
              <?= e($c['subject']) ?>
            </a>
          </td>
          <td class="text-muted" style="font-size:12.5px"><?= e($c['email']) ?></td>
          <td class="cent text-muted"><?= substr($c['created_at'], 0, 10) ?></td>
          <td class="cent">
            <span class="badge <?= $c['is_read'] ? 'badge-muted' : 'badge-danger' ?>">
              <?= $c['is_read'] ? '읽음' : '미읽음' ?>
            </span>
          </td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <form method="POST" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="toggle_read">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <input type="hidden" name="_page" value="<?= $page ?>">
                <input type="hidden" name="_filter" value="<?= e($filter) ?>">
                <input type="hidden" name="_q" value="<?= e($keyword) ?>">
                <button type="submit" class="btn btn-link btn-xs"
                        title="<?= $c['is_read'] ? '미읽음으로' : '읽음으로' ?>">
                  <?= $c['is_read'] ? '↩' : '✓' ?>
                </button>
              </form>
              <form method="POST" class="del-form" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <input type="hidden" name="_page" value="<?= $page ?>">
                <input type="hidden" name="_filter" value="<?= e($filter) ?>">
                <input type="hidden" name="_q" value="<?= e($keyword) ?>">
                <button type="submit" class="btn btn-danger btn-xs">삭제</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <?php if ($pager['last_page'] > 1):
      $qs = ($filter || $keyword) ? '&' . http_build_query(array_filter(['filter' => $filter, 'q' => $keyword])) : '';
      $p  = $pager['page'];
      $lp = $pager['last_page'];
    ?>
    <div class="pagination">
      <a href="?page=<?= max(1, $p-1) ?><?= $qs ?>" class="pg-btn <?= $p<=1 ? 'disabled':'' ?>">&#8249;</a>
      <?php for ($i = max(1,$p-3); $i <= min($lp,$p+3); $i++): ?>
        <a href="?page=<?= $i ?><?= $qs ?>" class="pg-btn <?= $i===$p ? 'is-active':'' ?>"><?= $i ?></a>
      <?php endfor; ?>
      <a href="?page=<?= min($lp,$p+1) ?><?= $qs ?>" class="pg-btn <?= $p>=$lp ? 'disabled':'' ?>">&#8250;</a>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
