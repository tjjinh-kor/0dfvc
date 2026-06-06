<?php
header('Location: https://at.agromarket.kr/domeinfo/sanRealtime.do');
exit;

require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'auction-live');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/distribution.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <div class="auction-header">
      <h2 class="sub-content-title" style="margin-bottom:0;border:none;padding:0">실시간경매현황</h2>
      <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px">
        <div class="refresh-info">
          <span class="refresh-dot"></span>
          <span>마지막 갱신: <strong id="last-updated">–</strong></span>
          <button class="btn btn-outline btn-sm" onclick="loadAuction()" id="refresh-btn">수동 갱신</button>
        </div>
        <div class="countdown-bar">
          <span id="countdown-num">30</span>초 후 자동 갱신
          <div class="countdown-progress">
            <div class="countdown-fill" id="countdown-fill" style="width:100%"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- 필터 -->
    <div class="dist-filter">
      <span class="filter-label">상태</span>
      <div class="filter-tabs" id="status-tabs">
        <button class="filter-tab is-active" data-val="">전체</button>
        <button class="filter-tab" data-val="waiting">대기</button>
        <button class="filter-tab" data-val="ongoing">진행 중</button>
        <button class="filter-tab" data-val="completed">낙찰</button>
        <button class="filter-tab" data-val="cancelled">유찰</button>
      </div>
      <span class="filter-label">품목</span>
      <div class="filter-tabs" id="cat-tabs">
        <button class="filter-tab is-active" data-val="">전체</button>
        <button class="filter-tab" data-val="과일">과일</button>
        <button class="filter-tab" data-val="채소">채소</button>
        <button class="filter-tab" data-val="기타">기타</button>
      </div>
    </div>

    <!-- 로딩 -->
    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>경매 현황을 불러오는 중...</span>
    </div>

    <!-- 에러 -->
    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">경매 현황을 불러오는 데 실패했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadAuction()">다시 시도</button>
    </div>

    <!-- 테이블 -->
    <div class="tbl-wrap" id="auction-wrap" style="display:none">
      <table class="tbl-auction">
        <thead>
          <tr>
            <th style="width:70px">번호</th>
            <th style="text-align:left">품목</th>
            <th style="width:70px">대분류</th>
            <th>산지</th>
            <th style="width:50px">등급</th>
            <th style="width:80px">수량</th>
            <th style="width:100px">시작가</th>
            <th style="width:100px">낙찰가</th>
            <th style="width:80px">상태</th>
            <th style="width:90px">시각</th>
          </tr>
        </thead>
        <tbody id="auction-tbody"></tbody>
      </table>
    </div>

  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/config.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/distribution.js"></script>
<script>
/* ── 자동 갱신 상태 ────────────────────────────────────── */
var REFRESH_SEC = 30;
var countdown   = REFRESH_SEC;
var countTimer  = null;
var currentStatus = '';
var currentCat    = '';

/* ── 초기화 ─────────────────────────────────────────────── */
(function init() {
  Dist.initTabs('#status-tabs', function(val) { currentStatus = val; loadAuction(); });
  Dist.initTabs('#cat-tabs',    function(val) { currentCat    = val; loadAuction(); });
  loadAuction();
}());

/* ── 데이터 로드 ─────────────────────────────────────────── */
function loadAuction() {
  resetCountdown();
  Dist.hideError(); Dist.showSpinner();
  document.getElementById('auction-wrap').style.display = 'none';

  var params = {};
  if (currentStatus) params.status   = currentStatus;
  if (currentCat)    params.category = currentCat;

  Dist.apiFetch('/api/auction/live', params)
    .then(function(res) { renderAuction(res.data || []); })
    .catch(function()   { Dist.showError('데이터를 불러올 수 없습니다. 잠시 후 다시 시도해주세요.'); });
}

/* ── 테이블 렌더 ─────────────────────────────────────────── */
var STATUS_LABEL = {waiting:'대기', ongoing:'진행 중', completed:'낙찰', cancelled:'유찰'};
var CAT_MAP = {과일:'cat-badge-fruit', 채소:'cat-badge-veg', 기타:'cat-badge-etc'};

function renderAuction(rows) {
  Dist.hideSpinner();
  document.getElementById('last-updated').textContent = Dist.timeStr();

  if (!rows || rows.length === 0) {
    document.getElementById('auction-tbody').innerHTML =
      '<tr><td colspan="10" class="no-data">조회된 경매 데이터가 없습니다.</td></tr>';
    document.getElementById('auction-wrap').style.display = 'block';
    return;
  }

  var html = '';
  rows.forEach(function(r) {
    var sCls  = 'status-' + r.status;
    var sLbl  = STATUS_LABEL[r.status] || r.status;
    var cCls  = CAT_MAP[r.category] || '';
    var time  = (r.auction_at || '').substring(11, 16);
    var final = r.final_price > 0
      ? '<span class="final-price">' + Dist.num(r.final_price) + '원</span>'
      : '<span style="color:#bbb">–</span>';

    html += '<tr>'
      + '<td class="lot cent">' + r.lot_no + '</td>'
      + '<td>' + r.item_name + '</td>'
      + '<td class="cent"><span class="cat-badge ' + cCls + '">' + r.category + '</span></td>'
      + '<td class="cent">' + r.origin + '</td>'
      + '<td class="cent">' + r.grade + '</td>'
      + '<td class="right">' + Dist.num(r.quantity) + r.unit + '</td>'
      + '<td class="right">' + Dist.num(r.starting_price) + '원</td>'
      + '<td class="right">' + final + '</td>'
      + '<td class="cent"><span class="status-badge ' + sCls + '">' + sLbl + '</span></td>'
      + '<td class="cent" style="font-size:12px;color:var(--clr-text-sub)">' + time + '</td>'
      + '</tr>';
  });
  document.getElementById('auction-tbody').innerHTML = html;
  document.getElementById('auction-wrap').style.display = 'block';
}

/* ── 카운트다운 ─────────────────────────────────────────── */
function resetCountdown() {
  clearInterval(countTimer);
  countdown = REFRESH_SEC;
  updateCountdownUI();
  countTimer = setInterval(function() {
    countdown--;
    updateCountdownUI();
    if (countdown <= 0) loadAuction();
  }, 1000);
}

function updateCountdownUI() {
  var numEl  = document.getElementById('countdown-num');
  var fillEl = document.getElementById('countdown-fill');
  if (numEl)  numEl.textContent = countdown;
  if (fillEl) fillEl.style.width = (countdown / REFRESH_SEC * 100) + '%';
}
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
