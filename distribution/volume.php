<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'volume');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.volume-summary {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  margin-bottom: 20px;
}
.vol-card {
  background: var(--clr-primary-lt);
  border: 1px solid #c8e6c9;
  border-radius: var(--radius);
  padding: 14px 16px;
  text-align: center;
}
.vol-card .vc-num   { font-size: 20px; font-weight: 800; color: var(--clr-primary); }
.vol-card .vc-label { font-size: 12px; color: var(--clr-text-sub); margin-top: 3px; }
.tbl-volume { width: 100%; border-collapse: collapse; }
.tbl-volume th {
  background: var(--clr-primary);
  color: #fff;
  border: 1px solid var(--clr-primary-dk);
  padding: 10px 12px;
  font-size: 13px;
  font-weight: 600;
  text-align: center;
  white-space: nowrap;
}
.tbl-volume td {
  border: 1px solid var(--clr-border);
  padding: 9px 12px;
  font-size: 13.5px;
  vertical-align: middle;
}
.tbl-volume tbody tr:hover td { background: #f9fcf9; }
.tbl-volume td.cent  { text-align: center; }
.tbl-volume td.right { text-align: right; font-variant-numeric: tabular-nums; font-weight: 600; }
.tbl-volume tfoot td {
  border: 1px solid var(--clr-border);
  padding: 9px 12px;
  font-size: 13.5px;
  background: var(--clr-bg);
  font-weight: 700;
  text-align: right;
}
.tbl-volume tfoot td:first-child { text-align: center; }
.tbl-wrap { overflow-x: auto; }
@media (max-width: 480px) { .volume-summary { grid-template-columns: 1fr; } }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">반입물량</h2>

    <div class="dev-notice" id="dev-notice">
      📊 API 연결 전 테스트 데이터입니다.
    </div>

    <!-- 필터 -->
    <div class="dist-filter">
      <span class="filter-label">기준일</span>
      <input type="date" class="filter-date" id="filter-date">
      <span class="filter-label">품목</span>
      <div class="filter-tabs" id="cat-tabs">
        <button class="filter-tab is-active" data-val="">전체</button>
        <button class="filter-tab" data-val="과일">과일</button>
        <button class="filter-tab" data-val="채소">채소</button>
        <button class="filter-tab" data-val="기타">기타</button>
      </div>
    </div>

    <!-- 요약 카드 -->
    <div class="volume-summary" id="vol-summary" style="display:none">
      <div class="vol-card">
        <div class="vc-num" id="vol-items">-</div>
        <div class="vc-label">반입 품목 수</div>
      </div>
      <div class="vol-card">
        <div class="vc-num" id="vol-total">-</div>
        <div class="vc-label">총 반입량 (kg 환산)</div>
      </div>
      <div class="vol-card">
        <div class="vc-num" id="vol-origins">-</div>
        <div class="vc-label">반입 산지 수</div>
      </div>
    </div>

    <!-- 로딩 -->
    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>반입물량을 불러오는 중...</span>
    </div>

    <!-- 에러 -->
    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">반입물량을 불러오는 데 실패했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadVolume()">다시 시도</button>
    </div>

    <!-- 테이블 -->
    <div class="tbl-wrap" id="vol-wrap" style="display:none">
      <table class="tbl-volume">
        <thead>
          <tr>
            <th style="width:70px">대분류</th>
            <th style="text-align:left">품목</th>
            <th>산지</th>
            <th style="width:110px">반입량</th>
            <th style="width:60px">단위</th>
          </tr>
        </thead>
        <tbody id="vol-tbody"></tbody>
        <tfoot>
          <tr>
            <td colspan="3">합 계</td>
            <td id="vol-tfoot-total">–</td>
            <td>–</td>
          </tr>
        </tfoot>
      </table>
    </div>

  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/config.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/distribution.js"></script>
<script>
var DUMMY_VOLUME = [
  {category:'과일', item_name:'사과 (후지)',  origin:'경북 청송', quantity:5200, unit:'kg'},
  {category:'과일', item_name:'배 (원황)',    origin:'충남 천안', quantity:3800, unit:'kg'},
  {category:'과일', item_name:'감귤',          origin:'제주 서귀포', quantity:8500, unit:'kg'},
  {category:'과일', item_name:'포도 (샤인)',  origin:'경북 김천', quantity:1200, unit:'kg'},
  {category:'채소', item_name:'배추',          origin:'강원 영월', quantity:12000, unit:'kg'},
  {category:'채소', item_name:'무',            origin:'경기 이천', quantity:7800, unit:'kg'},
  {category:'채소', item_name:'대파',          origin:'전남 진도', quantity:3200, unit:'kg'},
  {category:'채소', item_name:'시금치',        origin:'경남 남해', quantity:1500, unit:'kg'},
  {category:'채소', item_name:'오이',          origin:'경북 상주', quantity:2400, unit:'kg'},
  {category:'기타', item_name:'마늘',          origin:'경남 창녕', quantity:4200, unit:'kg'},
  {category:'기타', item_name:'고추 (청양)',   origin:'충북 청주', quantity:1800, unit:'kg'},
  {category:'기타', item_name:'생강',          origin:'전남 완도', quantity:900,  unit:'kg'},
];

var currentCat = '';

(function init() {
  var dateEl = document.getElementById('filter-date');
  dateEl.value = Dist.today();
  dateEl.addEventListener('change', loadVolume);

  Dist.initTabs('#cat-tabs', function(val) {
    currentCat = val;
    loadVolume();
  });

  Dist.showDevNotice();
  loadVolume();
}());

function loadVolume() {
  var date = document.getElementById('filter-date').value;
  Dist.hideError(); Dist.showSpinner();
  document.getElementById('vol-wrap').style.display = 'none';
  document.getElementById('vol-summary').style.display = 'none';

  var params = {date: date};
  if (currentCat) params.category = currentCat;

  Dist.apiFetch('/api/receipt', params)
    .then(function(res) { renderVolume(res.data || []); })
    .catch(function() {
      var rows = DUMMY_VOLUME.filter(function(r) {
        return !currentCat || r.category === currentCat;
      });
      renderVolume(rows);
    });
}

var CAT_MAP = {과일:'cat-badge-fruit', 채소:'cat-badge-veg', 기타:'cat-badge-etc'};

function renderVolume(rows) {
  Dist.hideSpinner();
  if (!rows || rows.length === 0) {
    document.getElementById('vol-tbody').innerHTML =
      '<tr><td colspan="5" class="no-data">조회된 반입물량이 없습니다.</td></tr>';
    document.getElementById('vol-wrap').style.display = 'block';
    return;
  }

  var totalQty = 0;
  var origins  = {};
  var prevCat  = null;
  var html     = '';

  rows.forEach(function(r) {
    var qty = Number(r.quantity) || 0;
    totalQty += qty;
    origins[r.origin] = true;

    var cCls    = CAT_MAP[r.category] || '';
    var catCell = '';
    if (r.category !== prevCat) {
      catCell = '<td class="cent"><span class="cat-badge ' + cCls + '">' + r.category + '</span></td>';
      prevCat = r.category;
    } else {
      catCell = '<td></td>';
    }

    html += '<tr>'
      + catCell
      + '<td>' + r.item_name + '</td>'
      + '<td class="cent">' + r.origin + '</td>'
      + '<td class="right">' + Dist.num(qty) + '</td>'
      + '<td class="cent">' + r.unit + '</td>'
      + '</tr>';
  });

  document.getElementById('vol-tbody').innerHTML = html;
  document.getElementById('vol-tfoot-total').textContent = Dist.num(totalQty) + ' kg';
  document.getElementById('vol-wrap').style.display = 'block';

  var sumEl = document.getElementById('vol-summary');
  sumEl.style.display = 'grid';
  document.getElementById('vol-items').textContent = rows.length;
  document.getElementById('vol-total').textContent = Dist.num(totalQty);
  document.getElementById('vol-origins').textContent = Object.keys(origins).length;
}
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
