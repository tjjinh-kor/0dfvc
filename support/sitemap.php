<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'sitemap');
require_once dirname(__DIR__) . '/common/header.php';
?>
<style>
.sitemap-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 28px;
}
.sitemap-section { }
.sitemap-section-title {
  font-size: 15px;
  font-weight: 700;
  color: var(--clr-primary);
  border-left: 4px solid var(--clr-primary);
  padding: 8px 14px;
  background: var(--clr-primary-lt);
  margin-bottom: 10px;
}
.sitemap-section-title a {
  color: inherit;
  text-decoration: none;
}
.sitemap-section-title a:hover { text-decoration: underline; }
.sitemap-links { list-style: none; padding: 0; margin: 0; }
.sitemap-links li {
  border-bottom: 1px solid var(--clr-border);
}
.sitemap-links li:last-child { border-bottom: none; }
.sitemap-links a {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 9px 14px;
  font-size: 13.5px;
  color: var(--clr-text-sub);
  text-decoration: none;
  transition: all var(--ease);
}
.sitemap-links a::before {
  content: '';
  display: inline-block;
  width: 5px;
  height: 5px;
  border-right: 2px solid var(--clr-border);
  border-bottom: 2px solid var(--clr-border);
  transform: rotate(-45deg);
  flex-shrink: 0;
  transition: border-color var(--ease);
}
.sitemap-links a:hover {
  color: var(--clr-primary);
  background: var(--clr-primary-lt);
  padding-left: 20px;
}
.sitemap-links a:hover::before { border-color: var(--clr-primary); }
</style>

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
