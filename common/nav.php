<?php
if (empty($menu['section'])) return;
$_s    = $menu['section'];
$_p    = $menu['page'];
$_sec  = $menu['menus'][$_s] ?? null;
if (!$_sec) return;
?>
<aside class="side-nav" aria-label="서브 메뉴">
  <div class="side-nav-title"><?= htmlspecialchars($_sec['label']) ?></div>
  <ul class="side-nav-list">
    <?php foreach ($_sec['pages'] as $pKey => $pLabel): ?>
    <li>
      <a href="<?= BASE_PATH ?>/<?= $_s ?>/<?= $pKey ?>.php"
         class="<?= $_p === $pKey ? 'is-active' : '' ?>"
         <?= $_p === $pKey ? 'aria-current="page"' : '' ?>>
        <?= htmlspecialchars($pLabel) ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
</aside>
