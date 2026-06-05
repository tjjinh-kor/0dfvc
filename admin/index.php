<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();
$_admin_page = 'dashboard';
$_page_title = '대시보드';

// ── 통계 쿼리 ──────────────────────────────────────────────
$stats = ['notice' => 0, 'contact_total' => 0, 'contact_unread' => 0,
          'prices_today' => 0, 'unclaimed' => 0, 'unfit' => 0];
$recent_notices  = [];
$recent_contacts = [];

try {
    $db = get_db();

    $stats['notice']         = (int)$db->query('SELECT COUNT(*) FROM notice')->fetchColumn();
    $stats['contact_total']  = (int)$db->query('SELECT COUNT(*) FROM contact_inquiry')->fetchColumn();
    $stats['contact_unread'] = (int)$db->query('SELECT COUNT(*) FROM contact_inquiry WHERE is_answered = 0')->fetchColumn();
    $stats['prices_today']   = (int)$db->query("SELECT COUNT(*) FROM prices WHERE recorded_at = CURDATE()")->fetchColumn();
    $stats['unclaimed']      = (int)$db->query('SELECT COUNT(*) FROM unclaimed_products')->fetchColumn();
    $stats['unfit']          = (int)$db->query('SELECT COUNT(*) FROM unfit_products')->fetchColumn();

    $recent_notices = $db->query(
        'SELECT id, title, is_pinned, view_count, created_at FROM notice ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();

    $recent_contacts = $db->query(
        'SELECT id, name, subject, is_answered, created_at FROM contact_inquiry ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();

} catch (Throwable $e) {
    flash('error', 'DB 연결에 실패했습니다: ' . $e->getMessage());
}

require_once __DIR__ . '/admin_header.php';
?>

<!-- 통계 카드 -->
<div class="stat-grid">
  <div class="stat-card">
    <a href="<?= BASE_PATH ?>/admin/notice_list.php">
      <div class="stat-num"><?= $stats['notice'] ?></div>
      <div class="stat-label">공지사항</div>
    </a>
  </div>
  <div class="stat-card">
    <a href="<?= BASE_PATH ?>/admin/contact_list.php">
      <div class="stat-num <?= $stats['contact_unread'] > 0 ? 'danger' : '' ?>"><?= $stats['contact_unread'] ?></div>
      <div class="stat-label">미답변 문의</div>
      <div class="stat-hint">전체 <?= $stats['contact_total'] ?>건</div>
    </a>
  </div>
  <div class="stat-card">
    <a href="<?= BASE_PATH ?>/admin/prices_form.php">
      <div class="stat-num"><?= $stats['prices_today'] ?></div>
      <div class="stat-label">오늘 시세 입력</div>
      <div class="stat-hint"><?= date('Y-m-d') ?></div>
    </a>
  </div>
  <div class="stat-card">
    <a href="<?= BASE_PATH ?>/admin/unclaimed_form.php">
      <div class="stat-num"><?= $stats['unclaimed'] ?></div>
      <div class="stat-label">미수령상품</div>
    </a>
  </div>
  <div class="stat-card">
    <a href="<?= BASE_PATH ?>/admin/unfit_form.php">
      <div class="stat-num"><?= $stats['unfit'] ?></div>
      <div class="stat-label">부적합농산물 공시</div>
    </a>
  </div>
</div>

<!-- 최근 데이터 -->
<div class="dash-grid">

  <!-- 최근 공지사항 -->
  <div class="panel">
    <div class="panel-head">
      <span class="panel-title">최근 공지사항</span>
      <a href="<?= BASE_PATH ?>/admin/notice_list.php" class="btn btn-secondary btn-sm">전체 보기</a>
    </div>
    <div class="panel-body no-pad">
      <table class="adm-table">
        <thead>
          <tr>
            <th>제목</th>
            <th class="cent" style="width:70px">조회수</th>
            <th class="cent" style="width:110px">작성일</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recent_notices)): ?>
          <tr><td colspan="3" class="no-data">공지사항이 없습니다.</td></tr>
          <?php else: foreach ($recent_notices as $n): ?>
          <tr>
            <td class="tbl-ellipsis">
              <?php if ($n['is_pinned']): ?><span class="badge badge-primary" style="margin-right:5px">고정</span><?php endif; ?>
              <a href="<?= BASE_PATH ?>/admin/notice_form.php?id=<?= $n['id'] ?>"><?= e($n['title']) ?></a>
            </td>
            <td class="cent text-muted"><?= number_format($n['view_count']) ?></td>
            <td class="cent text-muted"><?= substr($n['created_at'], 0, 10) ?></td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- 최근 문의 -->
  <div class="panel">
    <div class="panel-head">
      <span class="panel-title">최근 문의</span>
      <a href="<?= BASE_PATH ?>/admin/contact_list.php" class="btn btn-secondary btn-sm">전체 보기</a>
    </div>
    <div class="panel-body no-pad">
      <table class="adm-table">
        <thead>
          <tr>
            <th style="width:90px">이름</th>
            <th>제목</th>
            <th class="cent" style="width:110px">접수일</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recent_contacts)): ?>
          <tr><td colspan="3" class="no-data">문의가 없습니다.</td></tr>
          <?php else: foreach ($recent_contacts as $c): ?>
          <tr>
            <td>
              <?php if (!$c['is_answered']): ?><span class="read-badge"></span><?php endif; ?>
              <?= e($c['name']) ?>
            </td>
            <td class="tbl-ellipsis">
              <a href="<?= BASE_PATH ?>/admin/contact_list.php?view=<?= $c['id'] ?>"><?= e($c['subject']) ?></a>
            </td>
            <td class="cent text-muted"><?= substr($c['created_at'], 0, 10) ?></td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
