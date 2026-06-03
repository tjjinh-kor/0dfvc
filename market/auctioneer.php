<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'auctioneer');
require_once dirname(__DIR__) . '/common/header.php';

/* 경매사 데이터 */
$auctioneers = [
  'fruit' => [
    ['name'=>'김민준', 'role'=>'수석 경매사',  'career'=>'경력 18년', 'items'=>'사과·배·포도·복숭아', 'cert'=>'농산물 경매사 1급'],
    ['name'=>'이서연', 'role'=>'경매사',       'career'=>'경력 11년', 'items'=>'감귤·딸기·수박·참외',  'cert'=>'농산물 경매사 1급'],
    ['name'=>'박지훈', 'role'=>'경매사',       'career'=>'경력 8년',  'items'=>'사과·배·단감',        'cert'=>'농산물 경매사 2급'],
    ['name'=>'최수빈', 'role'=>'경매사',       'career'=>'경력 6년',  'items'=>'수입 과일·열대과일',   'cert'=>'농산물 경매사 2급'],
  ],
  'veg' => [
    ['name'=>'정우진', 'role'=>'수석 경매사',  'career'=>'경력 14년', 'items'=>'배추·무·양파·마늘',   'cert'=>'농산물 경매사 1급'],
    ['name'=>'한소희', 'role'=>'경매사',       'career'=>'경력 9년',  'items'=>'대파·시금치·상추',     'cert'=>'농산물 경매사 1급'],
    ['name'=>'오태양', 'role'=>'경매사',       'career'=>'경력 5년',  'items'=>'고추·오이·호박·가지', 'cert'=>'농산물 경매사 2급'],
  ],
];
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.person-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 16px;
  margin-top: 8px;
}
.person-card {
  background: var(--clr-white);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  padding: 24px 16px 20px;
  text-align: center;
  transition: box-shadow var(--ease), transform var(--ease);
}
.person-card:hover {
  box-shadow: var(--shadow-md);
  transform: translateY(-2px);
}
.person-avatar {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: var(--clr-primary-lt);
  border: 3px solid var(--clr-primary);
  margin: 0 auto 14px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.person-name {
  font-size: 17px;
  font-weight: 800;
  color: var(--clr-text);
  margin-bottom: 4px;
}
.person-role {
  display: inline-block;
  padding: 3px 10px;
  background: var(--clr-primary);
  color: #fff;
  font-size: 12px;
  font-weight: 600;
  border-radius: 12px;
  margin-bottom: 10px;
}
.person-career {
  font-size: 13px;
  color: var(--clr-text-sub);
  margin-bottom: 6px;
}
.person-items {
  font-size: 13px;
  color: var(--clr-primary);
  font-weight: 600;
  margin-bottom: 8px;
}
.person-cert {
  font-size: 12px;
  color: var(--clr-text-sub);
  padding: 4px 10px;
  background: var(--clr-bg);
  border-radius: 4px;
  display: inline-block;
}
.panel-count {
  font-size: 13px;
  color: var(--clr-text-sub);
  margin-bottom: 16px;
}
.panel-count strong { color: var(--clr-primary); }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">경매사소개</h2>

    <div class="tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="fruit">과일</button></li>
        <li><button class="tab-btn" data-tab="veg">채소</button></li>
      </ul>

      <?php foreach (['fruit'=>'과일', 'veg'=>'채소'] as $key => $label): ?>
      <div class="tab-panel <?= $key === 'fruit' ? 'is-active' : '' ?>" data-tab="<?= $key ?>">
        <p class="panel-count">
          <strong><?= $label ?></strong> 담당 경매사 총 <strong><?= count($auctioneers[$key]) ?></strong>명
        </p>
        <div class="person-grid">
          <?php foreach ($auctioneers[$key] as $p): ?>
          <div class="person-card">
            <div class="person-avatar">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.5">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
            </div>
            <div class="person-name"><?= htmlspecialchars($p['name']) ?></div>
            <div class="person-role"><?= htmlspecialchars($p['role']) ?></div>
            <div class="person-career"><?= htmlspecialchars($p['career']) ?></div>
            <div class="person-items"><?= htmlspecialchars($p['items']) ?></div>
            <div class="person-cert"><?= htmlspecialchars($p['cert']) ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/tab.js"></script>
<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
