<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'wholesaler');
require_once dirname(__DIR__) . '/common/header.php';

$wholesalers = [
  'fruit' => [
    ['no'=>'F-01', 'store'=>'A01', 'company'=>'한빛청과',   'owner'=>'김영수', 'items'=>'사과·배·포도',    'tel'=>'042-000-0001'],
    ['no'=>'F-02', 'store'=>'A02', 'company'=>'청솔과일',   'owner'=>'이민호', 'items'=>'사과·복숭아',     'tel'=>'042-000-0002'],
    ['no'=>'F-03', 'store'=>'A03', 'company'=>'제주유통',   'owner'=>'박지원', 'items'=>'감귤·한라봉',     'tel'=>'042-000-0003'],
    ['no'=>'F-04', 'store'=>'A04', 'company'=>'풍성과일',   'owner'=>'정수연', 'items'=>'수입과일·포도',   'tel'=>'042-000-0004'],
    ['no'=>'F-05', 'store'=>'A05', 'company'=>'으뜸청과',   'owner'=>'최동준', 'items'=>'사과·배·단감',    'tel'=>'042-000-0005'],
    ['no'=>'F-06', 'store'=>'A06', 'company'=>'대한과일',   'owner'=>'윤서준', 'items'=>'수박·참외·딸기',  'tel'=>'042-000-0006'],
    ['no'=>'F-07', 'store'=>'A07', 'company'=>'금강청과',   'owner'=>'강민아', 'items'=>'배·포도·자두',    'tel'=>'042-000-0007'],
    ['no'=>'F-08', 'store'=>'A08', 'company'=>'미래과일',   'owner'=>'조현우', 'items'=>'열대과일·수입',   'tel'=>'042-000-0008'],
  ],
  'veg' => [
    ['no'=>'V-01', 'store'=>'B01', 'company'=>'싱싱채소',   'owner'=>'임재원', 'items'=>'배추·무·양파',    'tel'=>'042-000-0101'],
    ['no'=>'V-02', 'store'=>'B02', 'company'=>'녹색마트',   'owner'=>'한지수', 'items'=>'대파·시금치',     'tel'=>'042-000-0102'],
    ['no'=>'V-03', 'store'=>'B03', 'company'=>'충청채소',   'owner'=>'오민석', 'items'=>'고추·마늘·생강',  'tel'=>'042-000-0103'],
    ['no'=>'V-04', 'store'=>'B04', 'company'=>'새봄채소',   'owner'=>'신예진', 'items'=>'오이·호박·가지',  'tel'=>'042-000-0104'],
    ['no'=>'V-05', 'store'=>'B05', 'company'=>'자연채소',   'owner'=>'권태민', 'items'=>'상추·깻잎·쑥갓', 'tel'=>'042-000-0105'],
    ['no'=>'V-06', 'store'=>'B06', 'company'=>'사계절채소', 'owner'=>'황보영', 'items'=>'당근·브로콜리',   'tel'=>'042-000-0106'],
  ],
];
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.tbl-wholesaler { width: 100%; border-collapse: collapse; }
.tbl-wholesaler th {
  background: var(--clr-primary);
  color: #fff;
  border: 1px solid var(--clr-primary-dk);
  padding: 10px 12px;
  font-size: 13px;
  font-weight: 600;
  text-align: center;
  white-space: nowrap;
}
.tbl-wholesaler td {
  border: 1px solid var(--clr-border);
  padding: 10px 12px;
  font-size: 13.5px;
  vertical-align: middle;
}
.tbl-wholesaler tbody tr:hover td { background: #f9fcf9; }
.tbl-wholesaler td.cent { text-align: center; }
.store-no {
  display: inline-block;
  padding: 3px 9px;
  background: var(--clr-primary);
  color: #fff;
  font-size: 12px;
  font-weight: 700;
  border-radius: 4px;
}
.tbl-wrap { overflow-x: auto; }
.panel-count { font-size: 13px; color: var(--clr-text-sub); margin-bottom: 14px; }
.panel-count strong { color: var(--clr-primary); }
.tel-link { color: var(--clr-primary); text-decoration: none; font-size: 13px; }
.tel-link:hover { text-decoration: underline; }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">중도매인소개</h2>

    <div class="tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="fruit">과일</button></li>
        <li><button class="tab-btn" data-tab="veg">채소</button></li>
      </ul>

      <?php foreach (['fruit'=>'과일', 'veg'=>'채소'] as $key => $label): ?>
      <div class="tab-panel <?= $key === 'fruit' ? 'is-active' : '' ?>" data-tab="<?= $key ?>">
        <p class="panel-count">
          <strong><?= $label ?></strong> 부류 중도매인 총 <strong><?= count($wholesalers[$key]) ?></strong>개소
        </p>
        <div class="tbl-wrap">
          <table class="tbl-wholesaler">
            <thead>
              <tr>
                <th style="width:60px">순번</th>
                <th style="width:70px">점포번호</th>
                <th>상호명</th>
                <th style="width:80px">대표자</th>
                <th>취급 품목</th>
                <th style="width:120px">연락처</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($wholesalers[$key] as $i => $w): ?>
              <tr>
                <td class="cent"><?= $i + 1 ?></td>
                <td class="cent"><span class="store-no"><?= htmlspecialchars($w['store']) ?></span></td>
                <td><strong><?= htmlspecialchars($w['company']) ?></strong></td>
                <td class="cent"><?= htmlspecialchars($w['owner']) ?></td>
                <td><?= htmlspecialchars($w['items']) ?></td>
                <td class="cent">
                  <a href="tel:<?= htmlspecialchars($w['tel']) ?>" class="tel-link">
                    <?= htmlspecialchars($w['tel']) ?>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/tab.js"></script>
<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
