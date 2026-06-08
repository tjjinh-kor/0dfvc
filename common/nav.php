<?php
if (empty($menu['section'])) return;
$_s    = $menu['section'];
$_p    = $menu['page'];
$_sec  = $menu['menus'][$_s] ?? null;
if (!$_sec) return;

$_externalLinks = [
    'distribution' => [
        'auction-live'  => BASE_PATH . '/distribution/auction-live.php',
        'e-invoice'     => 'https://at.agromarket.kr/index.do',
        'online-market' => 'https://www.kafb2b.or.kr/client/mn/main/main.do',
    ],
];
?>
<aside class="side-nav" aria-label="서브 메뉴">
  <div class="side-nav-title"><?= htmlspecialchars($_sec['label']) ?></div>
  <ul class="side-nav-list">
    <?php foreach ($_sec['pages'] as $pKey => $pLabel):
        $_extUrl = $_externalLinks[$_s][$pKey] ?? null;
        $_href   = $_extUrl ?? (BASE_PATH . '/' . $_s . '/' . $pKey . '.php');
    ?>
    <li>
      <a href="<?= htmlspecialchars($_href) ?>"
         class="<?= $_p === $pKey ? 'is-active' : '' ?>"
         <?= $_p === $pKey ? 'aria-current="page"' : '' ?>
         <?= $_extUrl ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
        <?= htmlspecialchars($pLabel) ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
</aside>
