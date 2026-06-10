<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'wholesaler');
require_once dirname(__DIR__) . '/common/header.php';

$res  = apiGet('/api/wholesalers');
$data = $res['data'] ?? ['fruit' => [], 'veg' => []];
?>
<link rel="stylesheet" href="/assets/css/market.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">중도매인소개</h2>

    <div class="tab-wrap whs-tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="fruit">과일</button></li>
        <li><button class="tab-btn" data-tab="veg">채소</button></li>
      </ul>

      <?php foreach (['fruit' => '과일', 'veg' => '채소'] as $key => $label):
        $members = $data[$key] ?? [];
      ?>
      <div class="tab-panel <?= $key === 'fruit' ? 'is-active' : '' ?>" data-tab="<?= $key ?>">
        <p class="panel-count">
          <strong><?= $label ?></strong> 부류 중도매인 총 <strong><?= count($members) ?></strong>개소
        </p>

        <div class="tbl-wrap">
          <table class="tbl-wholesaler">
            <thead>
              <tr>
                <th style="width:72px">번호</th>
                <th style="width:150px">상호명</th>
                <th style="width:80px">대표자</th>
                <th>취급품목</th>
                <th style="width:128px">연락처</th>
                <th style="width:148px">비고</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($members)): ?>
              <tr>
                <td colspan="6" class="cent" style="padding:28px;color:var(--clr-text-sub);">
                  등록된 중도매인이 없습니다.
                </td>
              </tr>
              <?php else: ?>
              <?php foreach ($members as $w): ?>
              <tr>
                <td class="cent"><?= htmlspecialchars($w['brokcode'] ?? '-') ?></td>
                <td><strong><?= htmlspecialchars($w['company_name'] ?? '') ?></strong></td>
                <td class="cent"><?= htmlspecialchars($w['representative'] ?? '') ?></td>
                <td><?= htmlspecialchars($w['items'] ?? '') ?></td>
                <td class="cent">
                  <?php if (!empty($w['phone'])): ?>
                  <a href="tel:<?= htmlspecialchars($w['phone']) ?>" class="tel-link">
                    <?= htmlspecialchars($w['phone']) ?>
                  </a>
                  <?php else: ?>
                  <span class="tbl-empty">-</span>
                  <?php endif; ?>
                </td>
                <td class="cent">
                  <?php if (!empty($w['website_url'])): ?>
                  <a href="<?= htmlspecialchars($w['website_url']) ?>"
                     class="whs-site-link"
                     target="_blank"
                     rel="noopener noreferrer">홍보사이트</a>
                  <?php elseif (!empty($w['note'])): ?>
                  <span class="tbl-note"><?= htmlspecialchars($w['note']) ?></span>
                  <?php else: ?>
                  <span class="tbl-empty">-</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endforeach; ?>

    </div><!-- /.tab-wrap -->
  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/tab.js"></script>
<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
