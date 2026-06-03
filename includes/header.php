<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/common/functions.php';
}
$menu = $menu ?? getCurrentMenu('', '');
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="대전청과(주) - 대전광역시 유성구 대전농수산물도매시장 청과부류 도매시장">
<title><?= htmlspecialchars($menu['pageLabel'] ?: ($menu['sectionLabel'] ?: '홈')) ?> - <?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/reset.css">
<link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/common.css">
</head>
<body>

<header id="site-header">

  <!-- ① 상단 유틸리티 바 -->
  <div class="header-top">
    <div class="header-top-inner">
      <span class="header-address">대전광역시 유성구 도안대로 298 (대전농수산물도매시장) &nbsp;|&nbsp; 대표전화: 042-610-3400</span>
      <ul class="header-quick">
        <li><a href="<?= BASE_PATH ?>/distribution/price.php">시세현황</a></li>
        <li><a href="<?= BASE_PATH ?>/distribution/auction-live.php">실시간경매</a></li>
        <li><a href="<?= BASE_PATH ?>/distribution/e-invoice.php">전자송품장</a></li>
        <li><a href="<?= BASE_PATH ?>/support/inquiry.php">문의하기</a></li>
      </ul>
    </div>
  </div>

  <!-- ② 메인 헤더 -->
  <div class="header-main">
    <div class="header-inner">

      <!-- 로고 -->
      <h1 class="logo">
        <a href="<?= BASE_PATH ?>/">
          <img src="<?= BASE_PATH ?>/assets/images/logo/logo.png" alt="<?= SITE_NAME ?>"
               onerror="this.style.display='none'">
          <span class="logo-text"><?= SITE_NAME ?></span>
        </a>
      </h1>

      <!-- GNB -->
      <nav id="gnb" role="navigation" aria-label="주 메뉴">
        <ul class="gnb-list">
          <?php foreach ($menu['menus'] as $sKey => $section): ?>
          <li class="gnb-item<?= $menu['section'] === $sKey ? ' is-active' : '' ?>">
            <a href="<?= BASE_PATH ?>/<?= $sKey ?>/<?= array_key_first($section['pages']) ?>.php" class="gnb-link">
              <?= htmlspecialchars($section['label']) ?>
            </a>
            <div class="gnb-dropdown" role="menu">
              <?php foreach ($section['pages'] as $pKey => $pLabel): ?>
              <a href="<?= BASE_PATH ?>/<?= $sKey ?>/<?= $pKey ?>.php"
                 class="<?= ($menu['page'] === $pKey) ? 'is-active' : '' ?>"
                 role="menuitem">
                <?= htmlspecialchars($pLabel) ?>
              </a>
              <?php endforeach; ?>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <!-- 모바일 햄버거 버튼 -->
      <button class="mobile-menu-btn"
              aria-expanded="false"
              aria-controls="mobile-drawer"
              aria-label="메뉴 열기">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </button>

    </div>
  </div>

  <!-- ③ 모바일 드로어 -->
  <nav id="mobile-drawer" class="mobile-drawer" aria-label="모바일 메뉴" aria-hidden="true">
    <div class="mobile-drawer-header">
      <span><?= SITE_NAME ?></span>
      <button class="mobile-drawer-close" aria-label="메뉴 닫기">&#10005;</button>
    </div>
    <?php foreach ($menu['menus'] as $sKey => $section): ?>
    <div class="mobile-nav-group<?= $menu['section'] === $sKey ? ' is-open' : '' ?>">
      <button class="mobile-nav-title"
              aria-expanded="<?= $menu['section'] === $sKey ? 'true' : 'false' ?>">
        <?= htmlspecialchars($section['label']) ?>
        <svg class="chevron" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
          <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
      <ul class="mobile-nav-list">
        <?php foreach ($section['pages'] as $pKey => $pLabel): ?>
        <li>
          <a href="<?= BASE_PATH ?>/<?= $sKey ?>/<?= $pKey ?>.php"
             class="<?= ($menu['page'] === $pKey) ? 'is-active' : '' ?>">
            <?= htmlspecialchars($pLabel) ?>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </nav>

  <!-- 모바일 오버레이 -->
  <div class="mobile-overlay" id="mobileOverlay" aria-hidden="true"></div>

</header>

<!-- 페이지 타이틀 바 (서브 페이지에서만 표시) -->
<?php if ($menu['sectionLabel']): ?>
<div class="page-title-bar">
  <div class="page-title-inner">
    <h2 class="page-title-text"><?= htmlspecialchars($menu['sectionLabel']) ?></h2>
    <nav class="breadcrumb" aria-label="현재 위치">
      <ol>
        <li>
          <a href="<?= BASE_PATH ?>/">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            홈
          </a>
        </li>
        <li><?= htmlspecialchars($menu['sectionLabel']) ?></li>
        <?php if ($menu['pageLabel']): ?>
        <li aria-current="page"><?= htmlspecialchars($menu['pageLabel']) ?></li>
        <?php endif; ?>
      </ol>
    </nav>
  </div>
</div>
<?php endif; ?>

<main id="main-content">
