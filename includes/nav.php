<?php
// $menu 변수가 사전에 정의되어 있어야 합니다.
// 사용법: $menu = getCurrentMenu('section', 'page'); include '/includes/nav.php';
if (empty($menu['section'])) return;

$sKey    = $menu['section'];
$section = $menu['menus'][$sKey] ?? null;
if (!$section) return;
?>
<aside class="side-nav" aria-label="서브 메뉴">
  <div class="side-nav-title"><?= htmlspecialchars($section['label']) ?></div>
  <ul class="side-nav-list">
    <?php foreach ($section['pages'] as $pKey => $pLabel): ?>
    <li>
      <a href="<?= BASE_PATH ?>/<?= $sKey ?>/<?= $pKey ?>.php"
         class="<?= $menu['page'] === $pKey ? 'is-active' : '' ?>"
         <?= $menu['page'] === $pKey ? 'aria-current="page"' : '' ?>>
        <?= htmlspecialchars($pLabel) ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
</aside>
