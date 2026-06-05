<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'volume');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/distribution.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">반입물량</h2>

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
var currentCat = '';

(function init() {
  var dateEl = document.getElementById('filter-date');
  dateEl.value = Dist.today();
  dateEl.addEventListener('change', loadVolume);

  Dist.initTabs('#cat-tabs', function(val) {
    currentCat = val;
    loadVolume();
  });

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
      Dist.showError('데이터를 불러올 수 없습니다. 잠시 후 다시 시도해주세요.');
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
