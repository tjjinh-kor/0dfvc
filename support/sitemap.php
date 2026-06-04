<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'sitemap');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/support.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">사이트맵</h2>

    <div class="sitemap-grid">
      <?php foreach ($menu['menus'] as $sKey => $section): ?>
      <div class="sitemap-section">
        <div class="sitemap-section-title">
          <a href="/<?= $sKey ?>/<?= array_key_first($section['pages']) ?>.php">
            <?= htmlspecialchars($section['label']) ?>
          </a>
        </div>
        <ul class="sitemap-links">
          <?php foreach ($section['pages'] as $pKey => $pLabel): ?>
          <li>
            <a href="/<?= $sKey ?>/<?= $pKey ?>.php">
              <?= htmlspecialchars($pLabel) ?>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
