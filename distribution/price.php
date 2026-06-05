<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'price');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/distribution.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">시세현황</h2>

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
    <div class="price-summary" id="price-summary" style="display:none">
      <div class="price-summary-card">
        <div class="ps-num" id="sum-total">-</div>
        <div class="ps-label">전체 품목</div>
      </div>
      <div class="price-summary-card">
        <div class="ps-num chg-up" id="sum-up">-</div>
        <div class="ps-label">가격 상승</div>
      </div>
      <div class="price-summary-card">
        <div class="ps-num chg-dn" id="sum-dn">-</div>
        <div class="ps-label">가격 하락</div>
      </div>
      <div class="price-summary-card">
        <div class="ps-num chg-em" id="sum-em">-</div>
        <div class="ps-label">보합</div>
      </div>
    </div>

    <!-- 로딩 -->
    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>시세 정보를 불러오는 중...</span>
    </div>

    <!-- 에러 -->
    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">시세 정보를 불러오는 데 실패했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadPrices()">다시 시도</button>
    </div>

    <!-- 테이블 -->
    <div class="tbl-wrap" id="price-wrap" style="display:none">
      <table class="tbl-price" id="price-table">
        <thead>
          <tr>
            <th style="width:70px">대분류</th>
            <th style="text-align:left">품목</th>
            <th style="width:60px">단위</th>
            <th style="width:110px">금일시세</th>
            <th style="width:110px">전일시세</th>
            <th style="width:110px">전주시세</th>
            <th style="width:90px">등락</th>
          </tr>
        </thead>
        <tbody id="price-tbody"></tbody>
      </table>
    </div>

  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/config.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/distribution.js"></script>
<script>
var currentCat = '';

/* ── 초기화 ──────────────────────────────────────────── */
(function init() {
  var dateEl = document.getElementById('filter-date');
  dateEl.value = Dist.today();
  dateEl.addEventListener('change', loadPrices);

  Dist.initTabs('#cat-tabs', function(val) {
    currentCat = val;
    loadPrices();
  });

  loadPrices();
}());

/* ── 데이터 로드 ─────────────────────────────────────── */
function loadPrices() {
  var date = document.getElementById('filter-date').value;
  Dist.hideError(); Dist.showSpinner();
  document.getElementById('price-wrap').style.display = 'none';
  document.getElementById('price-summary').style.display = 'none';

  var params = {date: date};
  if (currentCat) params.category = currentCat;

  Dist.apiFetch('/api/prices', params)
    .then(function(res) { renderPrices(res.data || []); })
    .catch(function() {
      Dist.showError('데이터를 불러올 수 없습니다. 잠시 후 다시 시도해주세요.');
    });
}

/* ── 테이블 렌더 ─────────────────────────────────────── */
function renderPrices(rows) {
  Dist.hideSpinner();

  if (!rows || rows.length === 0) {
    document.getElementById('price-tbody').innerHTML =
      '<tr><td colspan="7" class="no-data">조회된 시세 정보가 없습니다.</td></tr>';
    document.getElementById('price-wrap').style.display = 'block';
    return;
  }

  var upCnt = 0, dnCnt = 0, emCnt = 0;
  var prevCat = null;
  var html = '';

  rows.forEach(function(r) {
    var dir = r.change_direction;
    if (dir === 'up') upCnt++; else if (dir === 'down') dnCnt++; else emCnt++;

    var cls   = dir === 'up' ? 'chg-up' : dir === 'down' ? 'chg-dn' : 'chg-em';
    var arrow = dir === 'up' ? '▲' : dir === 'down' ? '▼' : '–';
    var pct   = r.change_pct !== 0 ? ' ' + Math.abs(r.change_pct).toFixed(1) + '%' : '';

    var catMap   = {과일:'cat-badge-fruit', 채소:'cat-badge-veg', 기타:'cat-badge-etc'};
    var catClass = catMap[r.category] || '';

    var catCell = '';
    if (r.category !== prevCat) {
      catCell  = '<td class="cent"><span class="cat-badge ' + catClass + '">' + r.category + '</span></td>';
      prevCat  = r.category;
    } else {
      catCell = '<td></td>';
    }

    html += '<tr>'
      + catCell
      + '<td>' + r.item_name + '</td>'
      + '<td class="cent">' + r.unit + '</td>'
      + '<td class="num price-today">' + Dist.num(r.today_price) + '원</td>'
      + '<td class="num">' + Dist.num(r.yesterday_price) + '원</td>'
      + '<td class="num">' + Dist.num(r.week_ago_price) + '원</td>'
      + '<td class="cent ' + cls + '">' + arrow + pct + '</td>'
      + '</tr>';
  });

  document.getElementById('price-tbody').innerHTML = html;
  document.getElementById('price-wrap').style.display = 'block';

  var sumEl = document.getElementById('price-summary');
  sumEl.style.display = 'flex';
  document.getElementById('sum-total').textContent = rows.length;
  document.getElementById('sum-up').textContent = upCnt;
  document.getElementById('sum-dn').textContent = dnCnt;
  document.getElementById('sum-em').textContent = emCnt;
}
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
