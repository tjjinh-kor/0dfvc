<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'org_member';
$_page_title = '조직도 담당자 관리';

// ── POST: 삭제 ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        try {
            $db   = get_db();
            $stmt = $db->prepare('SELECT photo FROM organization_members WHERE id = ?');
            $stmt->execute([$id]);
            $row  = $stmt->fetch();
            if ($row && $row['photo'] !== '') {
                $file = dirname(__DIR__) . '/uploads/org/' . basename($row['photo']);
                if (is_file($file)) @unlink($file);
            }
            $db->prepare('DELETE FROM organization_members WHERE id = ?')->execute([$id]);
            flash('success', '담당자가 삭제되었습니다.');
        } catch (Throwable $e) {
            flash('error', '삭제 중 오류: ' . $e->getMessage());
        }
    }
    header('Location: ' . BASE_PATH . '/admin/org_member_list.php');
    exit;
}

// ── GET: 목록 ─────────────────────────────────────────────
$rows = [];
try {
    $stmt = get_db()->query(
        'SELECT id, dept, name, position, charge, email, photo, sort_order, is_active
         FROM organization_members
         ORDER BY dept, sort_order, id'
    );
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    flash('error', 'DB 오류: ' . $e->getMessage());
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <span class="panel-title"><?= e($_page_title) ?></span>
    <a href="<?= BASE_PATH ?>/admin/org_member_form.php" class="btn btn-primary btn-sm">+ 담당자 등록</a>
  </div>

  <div class="panel-body no-pad">
    <table class="adm-table" style="table-layout:auto">
      <thead>
        <tr>
          <th style="width:70px">부서</th>
          <th class="cent" style="width:52px">사진</th>
          <th style="min-width:90px">성명</th>
          <th style="min-width:90px">직위</th>
          <th>담당</th>
          <th style="width:160px">이메일</th>
          <th class="cent" style="width:50px">순서</th>
          <th class="cent" style="min-width:70px">활성</th>
          <th class="cent" style="width:110px">관리</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
        <tr><td colspan="9" class="no-data">등록된 담당자가 없습니다.</td></tr>
        <?php else: foreach ($rows as $m): ?>
        <tr>
          <td><?= e($m['dept']) ?></td>
          <td class="cent">
            <?php if ($m['photo'] !== ''): ?>
              <img src="<?= BASE_PATH ?>/uploads/org/<?= e(basename($m['photo'])) ?>"
                   alt=""
                   style="width:36px;height:36px;border-radius:50%;object-fit:cover;vertical-align:middle;">
            <?php else: ?>
              <span style="display:inline-flex;width:36px;height:36px;border-radius:50%;
                           background:var(--acc);color:#fff;align-items:center;
                           justify-content:center;font-weight:700;font-size:14px;">
                <?= e(preg_match('/./us', $m['name'], $ch) ? $ch[0] : substr($m['name'], 0, 1)) ?>
              </span>
            <?php endif; ?>
          </td>
          <td style="min-width:80px"><?= e($m['name']) ?></td>
          <td class="text-muted"><?= e($m['position']) ?></td>
          <td class="tbl-ellipsis"><?= e($m['charge']) ?></td>
          <td class="tbl-ellipsis"><?= e($m['email'] ?? '') ?></td>
          <td class="cent"><?= (int)$m['sort_order'] ?></td>
          <td class="cent">
            <?php if ($m['is_active']): ?>
              <span class="badge badge-primary">활성</span>
            <?php else: ?>
              <span class="badge badge-muted">비활성</span>
            <?php endif; ?>
          </td>
          <td class="cent">
            <div class="tbl-actions" style="justify-content:center">
              <a href="<?= BASE_PATH ?>/admin/org_member_form.php?id=<?= $m['id'] ?>"
                 class="btn btn-secondary btn-xs">수정</a>
              <form method="POST" class="del-form" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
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

<?php require_once __DIR__ . '/admin_footer.php'; ?>
