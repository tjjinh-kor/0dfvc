<?php
// 이 파일은 직접 호출하지 않음 — 각 페이지에서 require
// 필요 변수: $_admin_page (string), $_page_title (string)
$_flash = get_flash();
$_pg    = $_admin_page ?? '';
$_title = $_page_title ?? '관리자';

// 미읽음 문의 건수 (사이드바 배지용)
$_unread = 0;
try {
    $s = get_db()->query('SELECT COUNT(*) FROM contact_inquiry WHERE is_read = 0');
    $_unread = (int)$s->fetchColumn();
} catch (Throwable $e) { /* DB 미연결 시 무시 */ }

function _sb(string $page, string $cur): string {
    return $page === $cur ? ' is-active' : '';
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($_title) ?> - 대전청과 관리자</title>
  <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/admin.css">
</head>
<body>
<div class="adm-wrap">

<!-- ── 사이드바 ──────────────────────────────────── -->
<aside class="adm-sidebar">
  <div class="sb-logo">
    <div class="sb-logo-title">대전청과(주)</div>
    <div class="sb-logo-sub">관리자 시스템</div>
  </div>

  <nav class="sb-nav">
    <a href="<?= BASE_PATH ?>/admin/index.php" class="sb-link<?= _sb('dashboard', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      대시보드
    </a>

    <div class="sb-section-label">콘텐츠 관리</div>

    <a href="<?= BASE_PATH ?>/admin/notice_list.php" class="sb-link<?= _sb('notice', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
      공지사항 관리
    </a>

    <a href="<?= BASE_PATH ?>/admin/contact_list.php" class="sb-link<?= _sb('contact', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      문의 관리
      <?php if ($_unread > 0): ?>
        <span class="sb-badge"><?= $_unread ?></span>
      <?php endif; ?>
    </a>

    <a href="<?= BASE_PATH ?>/admin/org_member_list.php" class="sb-link<?= _sb('org_member', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      조직도 담당자 관리
    </a>

    <a href="<?= BASE_PATH ?>/admin/company_news_list.php" class="sb-link<?= _sb('company_news', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2z"/><path d="M16 2v4H8V2"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/><line x1="8" y1="9" x2="12" y2="9"/></svg>
      회사소식 관리
    </a>

    <a href="<?= BASE_PATH ?>/admin/social_gallery_list.php" class="sb-link<?= _sb('social_gallery', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
      사회공헌 활동사진
    </a>

    <a href="<?= BASE_PATH ?>/admin/wholesaler_list.php" class="sb-link<?= _sb('wholesaler', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      중도매인 관리
    </a>

    <div class="sb-section-label">공시 데이터</div>

    <a href="<?= BASE_PATH ?>/admin/prices_form.php" class="sb-link<?= _sb('prices', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
      시세 데이터
    </a>

    <a href="<?= BASE_PATH ?>/admin/unclaimed_form.php" class="sb-link<?= _sb('unclaimed', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
      미수령상품 관리
    </a>

    <a href="<?= BASE_PATH ?>/admin/unfit_form.php" class="sb-link<?= _sb('unfit', $_pg) ?>">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      부적합농산물 관리
    </a>

    <hr class="sb-divider">

    <a href="<?= BASE_PATH ?>/" target="_blank" class="sb-link">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
      사이트 바로가기
    </a>

    <a href="<?= BASE_PATH ?>/admin/logout.php" class="sb-link" style="color:rgba(255,100,100,.7)"
       onclick="return confirm('로그아웃 하시겠습니까?')">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      로그아웃
    </a>
  </nav>
</aside>

<!-- ── 메인 영역 ──────────────────────────────────── -->
<div class="adm-main">
  <header class="adm-topbar">
    <span class="adm-topbar-title"><?= e($_title) ?></span>
    <div class="adm-topbar-right">
      <span><?= e($_SESSION['admin_id'] ?? 'admin') ?></span>
      <a href="<?= BASE_PATH ?>/admin/logout.php" onclick="return confirm('로그아웃 하시겠습니까?')">로그아웃</a>
    </div>
  </header>

  <?php if ($_flash): ?>
  <div class="flash flash-<?= e($_flash['type']) ?>">
    <?= e($_flash['msg']) ?>
  </div>
  <?php endif; ?>

  <div class="adm-content">
