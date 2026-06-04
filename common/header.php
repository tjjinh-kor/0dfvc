<?php
if (!defined('SITE_NAME')) require_once __DIR__ . '/functions.php';
$menu = $menu ?? getCurrentMenu('', '');
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($menu['pageLabel'] ?: SITE_NAME) ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/reset.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/common.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/responsive.css">
</head>
<?php $isHome = $isHome ?? false; ?>
<body<?= $isHome ? ' class="is-home"' : '' ?>>

<header id="site-header">

    <!-- 상단 유틸리티 바 -->
    <div class="header-top">
        <div class="header-top-inner">
            <address class="header-address">대전광역시 대덕구 한밭대로 987 (오정농수산물도매시장)&nbsp;|&nbsp;대표전화: 042-622-7750</address>
            <ul class="header-quick">
                <li><a href="<?= BASE_PATH ?>/support/sitemap.php">사이트맵</a></li>
                <li><a href="<?= BASE_PATH ?>/support/inquiry.php">개인정보처리방침</a></li>
            </ul>
        </div>
    </div>

    <!-- 메인 헤더 -->
    <div class="header-main">
        <div class="header-inner">
            <h1 class="logo">
                <a href="<?= BASE_PATH ?>/">
                    <img src="<?= BASE_PATH ?>/assets/images/logo/logo.png" alt="<?= SITE_NAME ?>">
                </a>
            </h1>
            <nav id="gnb" aria-label="주메뉴">
                <ul class="gnb-list">
                    <?php foreach ($menu['menus'] as $key => $item): ?>
                    <li class="gnb-item <?= $menu['section'] === $key ? 'is-active' : '' ?>">
                        <a href="<?= BASE_PATH ?>/<?= $key ?>/<?= array_key_first($item['pages']) ?>.php" class="gnb-link"><?= htmlspecialchars($item['label']) ?></a>
                        <div class="gnb-dropdown">
                            <?php foreach ($item['pages'] as $pageKey => $pageLabel): ?>
                            <a href="<?= BASE_PATH ?>/<?= $key ?>/<?= $pageKey ?>.php"<?= ($menu['section'] === $key && $menu['page'] === $pageKey) ? ' class="is-active"' : '' ?>><?= htmlspecialchars($pageLabel) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="header-right">
                <button class="mobile-menu-btn" aria-label="메뉴 열기" aria-expanded="false">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
            </div>
        </div>
    </div>

</header>

<!-- 모바일 드로어 -->
<div id="mobile-drawer" class="mobile-drawer" aria-hidden="true">
    <div class="mobile-drawer-header">
        <span><?= SITE_NAME ?></span>
        <button class="mobile-drawer-close" aria-label="메뉴 닫기">&times;</button>
    </div>
    <nav aria-label="모바일 메뉴">
        <ul>
            <?php foreach ($menu['menus'] as $key => $item): ?>
            <li class="mobile-nav-group <?= $menu['section'] === $key ? 'is-open' : '' ?>">
                <button class="mobile-nav-title" aria-expanded="<?= $menu['section'] === $key ? 'true' : 'false' ?>">
                    <?= htmlspecialchars($item['label']) ?>
                    <span class="chevron">&#9660;</span>
                </button>
                <ul class="mobile-nav-list">
                    <?php foreach ($item['pages'] as $pageKey => $pageLabel): ?>
                    <li>
                        <a href="<?= BASE_PATH ?>/<?= $key ?>/<?= $pageKey ?>.php"<?= ($menu['section'] === $key && $menu['page'] === $pageKey) ? ' class="is-active"' : '' ?>><?= htmlspecialchars($pageLabel) ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</div>
<div id="mobileOverlay" class="mobile-overlay"></div>

<?php if ($menu['sectionLabel']): ?>
<div class="page-title-bar ptb-<?= htmlspecialchars($menu['section']) ?>">
    <div class="page-title-inner">
        <div class="page-title-left">
            <span class="page-title-sub"><?= htmlspecialchars($menu['sectionLabel']) ?></span>
            <span class="page-title-text"><?= htmlspecialchars($menu['pageLabel']) ?></span>
        </div>
        <nav class="breadcrumb" aria-label="breadcrumb">
            <ol>
                <li><a href="<?= BASE_PATH ?>/">홈</a></li>
                <li><?= htmlspecialchars($menu['sectionLabel']) ?></li>
                <li aria-current="page"><?= htmlspecialchars($menu['pageLabel']) ?></li>
            </ol>
        </nav>
    </div>
</div>
<?php endif; ?>
<?php if (!$isHome): ?>
<div style="height:118px;"></div>
<?php endif; ?>
<main id="main-content">
