<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'auctioneer');
require_once dirname(__DIR__) . '/common/header.php';

$res        = apiGet('/api/auctioneers');
$data       = $res['data'] ?? ['fruit' => [], 'veg' => []];
$uploadBase = BASE_PATH . '/uploads/org/';

function aucItems(string $charge): string {
    if ($charge === '') return '';
    $out = '';
    foreach (array_filter(array_map('trim', explode(',', $charge))) as $item) {
        $out .= '<span class="auc-pill">' . htmlspecialchars($item) . '</span>';
    }
    return $out;
}
?>
<link rel="stylesheet" href="/assets/css/market.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">경매사소개</h2>

    <div class="tab-wrap auc-tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="fruit">과일</button></li>
        <li><button class="tab-btn" data-tab="veg">채소</button></li>
      </ul>

      <?php foreach (['fruit' => '과일', 'veg' => '채소'] as $key => $label):
        $members = $data[$key] ?? [];
      ?>
      <div class="tab-panel <?= $key === 'fruit' ? 'is-active' : '' ?>" data-tab="<?= $key ?>">
        <p class="panel-count">
          <strong><?= $label ?></strong> 담당 경매사 총 <strong><?= count($members) ?></strong>명
        </p>

        <div class="auc-grid">
          <?php foreach ($members as $m):
            $photo   = ($m['photo'] ?? '') !== '' ? $uploadBase . htmlspecialchars($m['photo']) : null;
            $initial = str_first_char($m['name'] ?? '');
          ?>
          <div class="auc-card">

            <div class="auc-photo-wrap">
              <?php if ($photo): ?>
                <img class="auc-photo"
                     src="<?= $photo ?>"
                     alt="<?= htmlspecialchars($m['name']) ?>">
              <?php else: ?>
                <div class="auc-avatar"><?= htmlspecialchars($initial) ?></div>
              <?php endif; ?>
            </div>

            <div class="auc-info">
              <div class="auc-header">
                <span class="auc-name"><?= htmlspecialchars($m['name'] ?? '') ?></span>
                <span class="auc-badge">경매사</span>
              </div>

              <?php if (!empty($m['position'])): ?>
              <div class="auc-position"><?= htmlspecialchars($m['position']) ?></div>
              <?php endif; ?>

              <?php if (!empty($m['charge'])): ?>
              <div class="auc-items"><?= aucItems($m['charge']) ?></div>
              <?php endif; ?>

              <div class="auc-meta">
                <?php if (!empty($m['phone'])): ?>
                <div class="auc-meta-row">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.72 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.63 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.6a16 16 0 0 0 6.29 6.29l.97-.97a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                  <a href="tel:<?= htmlspecialchars($m['phone']) ?>" class="auc-link"><?= htmlspecialchars($m['phone']) ?></a>
                </div>
                <?php endif; ?>

                <?php if (!empty($m['email'])): ?>
                <div class="auc-meta-row">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                  <a href="mailto:<?= htmlspecialchars($m['email']) ?>" class="auc-link"><?= htmlspecialchars($m['email']) ?></a>
                </div>
                <?php endif; ?>

                <?php if (empty($m['phone']) && empty($m['email'])): ?>
                <div class="auc-meta-row auc-meta-none">연락처 미등록</div>
                <?php endif; ?>
              </div>
            </div>

          </div>
          <?php endforeach; ?>
        </div><!-- /.auc-grid -->
      </div>
      <?php endforeach; ?>

    </div><!-- /.tab-wrap -->
  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/tab.js"></script>
<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
