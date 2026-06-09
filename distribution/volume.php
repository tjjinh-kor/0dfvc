<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'volume');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/distribution.css">
<style>
/* ── 안내 박스 ──────────────────────────────────── */
.vol-notice {
  display: flex;
  align-items: flex-start;
  gap: 20px;
  padding: 18px 24px;
  background: #f7f8f8;
  border: 1px solid #e4e4e4;
  border-radius: 10px;
  margin-bottom: 20px;
}
.vol-notice-icon {
  flex-shrink: 0;
  width: 50px;
  height: 50px;
  background: #fff;
  border: 1px solid #e0e0e0;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.vol-notice-list {
  list-style: none;
  margin: 5px 0 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-size: 13.5px;
  color: #555;
  line-height: 1.7;
}
.vol-notice-list li {
  display: flex;
  align-items: flex-start;
  gap: 7px;
}
.vol-notice-list li::before {
  content: '•';
  color: var(--clr-primary);
  font-weight: 900;
  font-size: 15px;
  flex-shrink: 0;
  line-height: 1.7;
}

/* ── 필터 카드 ──────────────────────────────────── */
.vol-filter {
  display: flex;
  flex-direction: column;
  gap: 16px;
  padding: 20px 24px;
  background: #fff;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  box-shadow: 0 1px 4px rgba(0,0,0,.06);
  margin-bottom: 20px;
}
.vol-filter-row {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  gap: 10px 12px;
}
.vol-filter .filter-group {
  display: inline-flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 5px;
}
.vol-filter .filter-label {
  font-size: 12px;
  font-weight: 600;
  color: #666;
  white-space: nowrap;
  letter-spacing: -.01em;
}
.vol-filter .filter-date,
.vol-filter .filter-select {
  height: 36px;
  padding: 0 10px;
  border: 1px solid #d8d8d8;
  border-radius: 5px;
  font-size: 14px;
  background: #fafafa;
  color: #222;
  font-family: inherit;
  transition: border-color .15s, background .15s;
}
.vol-filter .filter-date   { width: 132px; }
.vol-filter .filter-select { min-width: 96px; }
.vol-filter .filter-date:focus,
.vol-filter .filter-select:focus { outline: none; border-color: var(--clr-primary); background: #fff; }

/* 날짜 컨트롤 전체 묶음 (날짜범위 + 기간버튼) */
.vol-date-ctrls {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

/* 날짜 범위 묶음 */
.vol-date-range {
  display: flex;
  align-items: center;
  gap: 6px;
}
.vol-date-sep {
  font-size: 14px;
  color: #bbb;
  flex-shrink: 0;
}

/* 빠른 날짜 버튼 */
.vol-quick-btns {
  display: flex;
  gap: 4px;
  flex-wrap: wrap;
  align-items: center;
}
.vol-quick-btn {
  height: 36px;
  padding: 0 13px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid #d8d8d8;
  border-radius: 5px;
  background: #f6f6f6;
  color: #555;
  cursor: pointer;
  font-family: inherit;
  transition: border-color .12s, color .12s, background .12s;
  white-space: nowrap;
  letter-spacing: -.01em;
}
.vol-quick-btn:hover { border-color: var(--clr-primary); color: var(--clr-primary); background: #f0f8f1; }
.vol-quick-btn.is-active {
  background: var(--clr-primary);
  border-color: var(--clr-primary);
  color: #fff;
}

/* 조회 버튼 */
.vol-filter .filter-btn {
  height: 36px;
  padding: 0 30px;
  background: #2a2a2a;
  color: #fff;
  border: none;
  border-radius: 5px;
  font-size: 14px;
  font-weight: 700;
  font-family: inherit;
  cursor: pointer;
  letter-spacing: .04em;
  transition: background .15s;
  white-space: nowrap;
}
.vol-filter .filter-btn:hover { background: var(--clr-primary); }

/* ── 건수 표시 ──────────────────────────────────── */
.vol-meta {
  display: none;
  font-size: 13px;
  color: #999;
  margin-bottom: 10px;
  text-align: right;
  padding-right: 2px;
}
.vol-meta strong { color: var(--clr-primary); font-weight: 700; font-size: 14px; }

/* ── 조회 필요 안내 ─────────────────────────────── */
.vol-pending {
  display: none;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 56px 20px;
  gap: 14px;
  color: #aaa;
  font-size: 14px;
  line-height: 1.7;
  text-align: center;
}
.vol-pending p { margin: 0; }

/* ── 테이블 래퍼: 카드형 ─────────────────────────── */
#vol-wrap {
  border: 1px solid #e4e4e4;
  border-radius: 10px;
  overflow: auto;
  box-shadow: 0 2px 12px rgba(0,0,0,.06);
}

/* ── 반입물량 테이블 ─────────────────────────────── */
.tbl-vol {
  width: 100%;
  border-collapse: collapse;
  table-layout: auto;
}
.tbl-vol thead tr { border-bottom: 2px solid #c6c6c6; }
.tbl-vol th {
  background: #f7f8f8;
  color: #2a2a2a;
  border-right: 1px solid #e6e6e6;
  padding: 14px 20px;
  font-size: 14px;
  font-weight: 700;
  text-align: center;
  white-space: nowrap;
  line-height: 1.4;
  letter-spacing: -.01em;
}
.tbl-vol th:last-child { border-right: none; }
.tbl-vol td {
  border-bottom: 1px solid #efefef;
  border-right: 1px solid #f3f3f3;
  padding: 13px 20px;
  font-size: 14px;
  line-height: 1.6;
  vertical-align: middle;
  color: #2d2d2d;
  white-space: nowrap;
  word-break: keep-all;
}
.tbl-vol td:last-child  { border-right: none; }
.tbl-vol tbody tr:last-child td { border-bottom: none; }
.tbl-vol tbody tr:hover td { background: #f3f9f4; }
.tbl-vol td.num {
  text-align: right;
  font-variant-numeric: tabular-nums;
  font-feature-settings: "tnum";
  color: #1a1a1a;
  letter-spacing: -.01em;
}
.tbl-vol td.txt  { text-align: left; }
.tbl-vol td.cent { text-align: center; }

/* 합계 행 */
.tbl-vol tfoot td {
  background: #f7f8f8;
  border-top: 2px solid #c6c6c6;
  border-bottom: none;
  border-right: 1px solid #f3f3f3;
  padding: 13px 20px;
  font-size: 14px;
  font-weight: 700;
  color: #1a1a1a;
}
.tbl-vol tfoot td:last-child { border-right: none; }
.tbl-vol tfoot td.num {
  text-align: right;
  font-variant-numeric: tabular-nums;
  font-feature-settings: "tnum";
}

/* 컬럼 너비 */
.tbl-vol col.c-date   { width: 108px; }
.tbl-vol col.c-item   { width: 76px; }
.tbl-vol col.c-grade  { width: 88px; }
.tbl-vol col.c-cnt    { width: 80px; }
.tbl-vol col.c-qty    { width: 90px; }
.tbl-vol col.c-wt     { width: 105px; }
.tbl-vol col.c-remark { width: 120px; }

/* ── 페이지네이션 ────────────────────────────────── */
.vol-pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  padding: 16px 0 4px;
  flex-wrap: wrap;
}

@media (max-width: 768px) {
  .tbl-vol th, .tbl-vol td { padding: 11px 13px; font-size: 13px; }
  .vol-filter  { padding: 14px 16px; gap: 14px; }
  .vol-notice  { padding: 14px 16px; gap: 12px; }
  .vol-filter .filter-date { width: 120px; }
  .vol-filter .filter-select { min-width: 82px; }
  .vol-filter .filter-btn { padding: 0 24px; }
}
@media (max-width: 480px) {
  .vol-notice-icon { width: 40px; height: 40px; }
  .vol-notice-list { font-size: 13px; }
  .vol-quick-btn  { padding: 0 10px; font-size: 12px; }
  .vol-filter .filter-date { width: 108px; font-size: 13px; }
  .vol-filter .filter-select { font-size: 13px; }
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">반입물량</h2>

    <!-- 안내 박스 -->
    <div class="vol-notice">
      <div class="vol-notice-icon">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#4caf50" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
      </div>
      <ul class="vol-notice-list">
        <li>품목 또는 품종을 꼭 입력해 주세요!</li>
        <li>한번에 조회 할 수 있는 날짜범위는 최대 1개월 입니다</li>
        <li>조회내역은 정산자료이며, 당일 자료는 오후 5시 이후에 열람이 가능합니다.</li>
      </ul>
    </div>

    <!-- 필터 -->
    <div class="vol-filter">
      <!-- 날짜 행 -->
      <div class="vol-filter-row">
        <span class="filter-group">
          <label class="filter-label">정산일자</label>
          <div class="vol-date-ctrls">
            <div class="vol-date-range">
              <input type="date" class="filter-date" id="filter-date-from">
              <span class="vol-date-sep">~</span>
              <input type="date" class="filter-date" id="filter-date-to">
            </div>
            <div class="vol-quick-btns">
              <button class="vol-quick-btn" data-range="prev">전일</button>
              <button class="vol-quick-btn is-active" data-range="today">당일</button>
              <button class="vol-quick-btn" data-range="3d">3일</button>
              <button class="vol-quick-btn" data-range="1w">1주일</button>
              <button class="vol-quick-btn" data-range="1m">1개월</button>
            </div>
          </div>
        </span>
      </div>
      <!-- 조건 행 -->
      <div class="vol-filter-row">
        <span class="filter-group">
          <label class="filter-label" for="filter-cat">과채구분</label>
          <select class="filter-select" id="filter-cat">
            <option value="">전체</option>
          </select>
        </span>
        <span class="filter-group">
          <label class="filter-label" for="filter-item">품목</label>
          <select class="filter-select" id="filter-item">
            <option value="">전체</option>
          </select>
        </span>
        <span class="filter-group">
          <label class="filter-label" for="filter-grade">품종</label>
          <select class="filter-select" id="filter-grade">
            <option value="">전체</option>
          </select>
        </span>
        <button class="filter-btn" onclick="loadVolume()">조회</button>
      </div>
    </div>

    <!-- 로딩 스피너 -->
    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>조회 중...</span>
    </div>

    <!-- 조회 필요 안내 -->
    <div class="vol-pending" id="vol-pending" style="display:none">
      <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#bbb" stroke-width="1.5">
        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
      </svg>
      <p id="vol-pending-msg">조건을 설정하고 조회 버튼을 눌러주세요.</p>
    </div>

    <!-- 에러 -->
    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">자료 조회 중 오류가 발생했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadVolume()">다시 시도</button>
    </div>

    <!-- 건수 -->
    <div class="vol-meta" id="vol-meta"></div>

    <!-- 테이블 -->
    <div id="vol-wrap" style="display:none">
      <table class="tbl-vol">
        <colgroup>
          <col class="c-date">
          <col class="c-item">
          <col class="c-grade">
          <col class="c-cnt">
          <col class="c-qty">
          <col class="c-wt">
          <col class="c-remark">
        </colgroup>
        <thead>
          <tr>
            <th>정산일자</th>
            <th>품목</th>
            <th>품종</th>
            <th>건수</th>
            <th>수량</th>
            <th>물량(kg)</th>
            <th>비고</th>
          </tr>
        </thead>
        <tbody id="vol-tbody"></tbody>
        <tfoot id="vol-tfoot" style="display:none">
          <tr>
            <td colspan="3" class="txt" style="color:#555;font-weight:700">합 계</td>
            <td class="num" id="vol-sum-count">-</td>
            <td class="num" id="vol-sum-qty">-</td>
            <td class="num" id="vol-sum-weight">-</td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- 페이지네이션 -->
    <div class="vol-pagination" id="vol-pagination"></div>

  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/config.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/distribution.js"></script>
<script>
var allRows      = [];
var filteredRows = [];
var currentPage  = 1;
var PAGE_SIZE    = 20;
var activeRange  = 'today';

/* ── 초기화 ─────────────────────────────────────── */
(function init() {
  setDateRange('today');

  /* 빠른 날짜 버튼 */
  document.querySelectorAll('.vol-quick-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      setDateRange(this.dataset.range);
    });
  });

  /* 날짜 직접 변경 */
  ['filter-date-from', 'filter-date-to'].forEach(function (id) {
    document.getElementById(id).addEventListener('change', function () {
      setActiveBtn(null);
      onDateChange();
    });
  });

  /* 과채구분 변경 → 품목/품종 재구성 + 그리드 초기화 */
  document.getElementById('filter-cat').addEventListener('change', function () {
    var cat = this.value;
    var sub = cat ? allRows.filter(function (r) { return r.category === cat; }) : allRows;
    rebuildItemSelect(sub);
    rebuildGradeSelect(sub);
    clearGrid();
    showPending('검색조건이 변경되었습니다. 조회 버튼을 눌러주세요.');
  });

  /* 품목 변경 → 품종 재구성 + 그리드 초기화 */
  document.getElementById('filter-item').addEventListener('change', function () {
    var cat  = document.getElementById('filter-cat').value;
    var item = this.value;
    var sub  = allRows.filter(function (r) {
      return (!cat || r.category === cat) && (!item || r.item_name === item);
    });
    rebuildGradeSelect(sub);
    clearGrid();
    showPending('검색조건이 변경되었습니다. 조회 버튼을 눌러주세요.');
  });

  /* 품종 변경 → 그리드 초기화 */
  document.getElementById('filter-grade').addEventListener('change', function () {
    clearGrid();
    showPending('검색조건이 변경되었습니다. 조회 버튼을 눌러주세요.');
  });

  showPending('조건을 설정하고 조회 버튼을 눌러주세요.');
}());

/* ── 빠른 날짜 설정 ──────────────────────────────── */
function setDateRange(range) {
  var today = Dist.today();
  var from  = today, to = today;

  if (range === 'prev') {
    var d = new Date(today); d.setDate(d.getDate() - 1);
    from = to = fmtDate(d);
  } else if (range === 'today') {
    from = to = today;
  } else if (range === '3d') {
    var d = new Date(today); d.setDate(d.getDate() - 2);
    from = fmtDate(d);
  } else if (range === '1w') {
    var d = new Date(today); d.setDate(d.getDate() - 6);
    from = fmtDate(d);
  } else if (range === '1m') {
    var d = new Date(today); d.setMonth(d.getMonth() - 1);
    from = fmtDate(d);
  }

  document.getElementById('filter-date-from').value = from;
  document.getElementById('filter-date-to').value   = to;
  setActiveBtn(range);
  onDateChange();
}

function fmtDate(d) {
  return d.getFullYear() + '-'
    + ('0' + (d.getMonth() + 1)).slice(-2) + '-'
    + ('0' + d.getDate()).slice(-2);
}

function setActiveBtn(range) {
  activeRange = range;
  document.querySelectorAll('.vol-quick-btn').forEach(function (btn) {
    btn.classList.toggle('is-active', btn.dataset.range === range);
  });
}

function onDateChange() {
  allRows = []; filteredRows = [];
  resetSubFilters();
  clearGrid();
  showPending('날짜가 변경되었습니다. 조회 버튼을 눌러주세요.');
  preloadDropdowns();
}

/* ── 드롭다운 사전 로딩 (품목/품종 선택 없이 날짜 기준으로만 옵션 구성) ── */
function preloadDropdowns() {
  var dateFrom = document.getElementById('filter-date-from').value;
  var dateTo   = document.getElementById('filter-date-to').value;
  if (!dateFrom || !dateTo) return;

  Dist.apiFetch('/api/receipt', { date_from: dateFrom, date_to: dateTo })
    .then(function (res) {
      if (res.success && Array.isArray(res.data) && res.data.length) {
        allRows = res.data;
        populateDropdowns();
      }
    })
    .catch(function () { /* 사전 로딩 실패는 무시 */ });
}

/* ── 상태 헬퍼 ──────────────────────────────────── */
function clearGrid() {
  filteredRows = [];
  currentPage  = 1;
  document.getElementById('vol-wrap').style.display       = 'none';
  document.getElementById('vol-pagination').innerHTML     = '';
  document.getElementById('vol-meta').style.display       = 'none';
  document.getElementById('vol-tbody').innerHTML          = '';
  document.getElementById('vol-tfoot').style.display      = 'none';
}

function showPending(msg) {
  Dist.hideError();
  Dist.hideSpinner();
  document.getElementById('vol-pending-msg').textContent = msg || '조회 버튼을 눌러주세요.';
  document.getElementById('vol-pending').style.display   = 'flex';
}

function hidePending() {
  document.getElementById('vol-pending').style.display = 'none';
}

function resetSubFilters() {
  ['filter-cat', 'filter-item', 'filter-grade'].forEach(function (id) {
    document.getElementById(id).innerHTML = optHtml('', '전체');
  });
}

/* ── API 호출 ────────────────────────────────────── */
function loadVolume() {
  var dateFrom = document.getElementById('filter-date-from').value;
  var dateTo   = document.getElementById('filter-date-to').value;
  var item     = document.getElementById('filter-item').value;
  var grade    = document.getElementById('filter-grade').value;

  if (!item && !grade) {
    showPending('품목 또는 품종 중 하나는 선택해 주세요.');
    return;
  }

  if (!dateFrom || !dateTo) {
    showPending('날짜를 선택해 주세요.');
    return;
  }

  /* 최대 1개월(31일) 클라이언트 검증 */
  var d1 = new Date(dateFrom), d2 = new Date(dateTo);
  if (d2 < d1) {
    var tmp = dateFrom; dateFrom = dateTo; dateTo = tmp;
    d1 = new Date(dateFrom); d2 = new Date(dateTo);
    document.getElementById('filter-date-from').value = dateFrom;
    document.getElementById('filter-date-to').value   = dateTo;
  }
  if (Math.round((d2 - d1) / 86400000) > 31) {
    showPending('날짜 범위는 최대 1개월(31일)까지 조회 가능합니다.');
    return;
  }

  /* preloadDropdowns 로 이미 해당 날짜 데이터가 로딩된 경우 재호출 없이 필터만 적용 */
  if (allRows.length) {
    hidePending();
    Dist.hideError();
    clearGrid();
    applyFilters();
    return;
  }

  hidePending();
  Dist.hideError();
  clearGrid();
  Dist.showSpinner();

  Dist.apiFetch('/api/receipt', { date_from: dateFrom, date_to: dateTo })
    .then(function (res) {
      Dist.hideSpinner();
      if (!res.success) {
        clearGrid();
        Dist.showError(res.message || '자료 조회 중 오류가 발생했습니다.');
        return;
      }
      allRows = res.data || [];
      populateDropdowns();
      applyFilters();
    })
    .catch(function () {
      Dist.hideSpinner();
      clearGrid();
      Dist.showError('자료 조회 중 오류가 발생했습니다.');
    });
}

/* ── 드롭다운 재구성 ────────────────────────────── */
function populateDropdowns() {
  rebuildCatSelect();
  var cat    = document.getElementById('filter-cat').value;
  var catSub = cat ? allRows.filter(function (r) { return r.category === cat; }) : allRows;
  rebuildItemSelect(catSub);
  var item    = document.getElementById('filter-item').value;
  var itemSub = catSub.filter(function (r) { return !item || r.item_name === item; });
  rebuildGradeSelect(itemSub);
}

function rebuildCatSelect() {
  var sel  = document.getElementById('filter-cat');
  var prev = sel.value;
  var vals = unique(allRows, 'category');
  sel.innerHTML = optHtml('', '전체') + vals.map(function (v) { return optHtml(v, v); }).join('');
  sel.value = vals.indexOf(prev) !== -1 ? prev : '';
}

function rebuildItemSelect(source) {
  var sel  = document.getElementById('filter-item');
  var prev = sel.value;
  var vals = unique(source, 'item_name');
  sel.innerHTML = optHtml('', '전체') + vals.map(function (v) { return optHtml(v, v); }).join('');
  sel.value = vals.indexOf(prev) !== -1 ? prev : '';
}

function rebuildGradeSelect(source) {
  var sel  = document.getElementById('filter-grade');
  var prev = sel.value;
  var vals = unique(source, 'grade');
  sel.innerHTML = optHtml('', '전체') + vals.map(function (v) { return optHtml(v, v); }).join('');
  sel.value = vals.indexOf(prev) !== -1 ? prev : '';
}

/* ── 클라이언트 필터 적용 ────────────────────────── */
function applyFilters() {
  var cat   = document.getElementById('filter-cat').value;
  var item  = document.getElementById('filter-item').value;
  var grade = document.getElementById('filter-grade').value;

  filteredRows = allRows.filter(function (r) {
    return (!cat   || r.category  === cat)
        && (!item  || r.item_name === item)
        && (!grade || r.grade     === grade);
  });

  currentPage = 1;
  renderVolume();
}

/* ── 테이블 렌더 ─────────────────────────────────── */
function renderVolume() {
  var metaEl = document.getElementById('vol-meta');
  metaEl.innerHTML = '총 <strong>' + filteredRows.length + '</strong>건';
  metaEl.style.display = 'block';

  if (!filteredRows.length) {
    document.getElementById('vol-tbody').innerHTML =
      '<tr><td colspan="7" class="no-data">조회된 반입물량이 없습니다.</td></tr>';
    document.getElementById('vol-wrap').style.display  = 'block';
    document.getElementById('vol-tfoot').style.display = 'none';
    return;
  }

  renderPage();
}

function renderPage() {
  var start    = (currentPage - 1) * PAGE_SIZE;
  var pageRows = filteredRows.slice(start, start + PAGE_SIZE);
  var html     = '';

  pageRows.forEach(function (r) {
    var dateStr = r.arrival_date || '';
    html += '<tr>'
      + '<td class="cent">' + dateStr + '</td>'
      + '<td class="txt">'  + (r.item_name || '-') + '</td>'
      + '<td class="txt">'  + (r.grade     || '-') + '</td>'
      + '<td class="num">'  + Dist.num(r.box_count) + '</td>'
      + '<td class="num">'  + Dist.num(r.quantity)  + '</td>'
      + '<td class="num">'  + Dist.num(r.weight)    + '</td>'
      + '<td></td>'
      + '</tr>';
  });

  document.getElementById('vol-tbody').innerHTML   = html;
  document.getElementById('vol-wrap').style.display = 'block';

  /* 합계 (filteredRows 전체 기준) */
  var sumCount = 0, sumQty = 0, sumWeight = 0;
  filteredRows.forEach(function (r) {
    sumCount  += Number(r.box_count) || 0;
    sumQty    += Number(r.quantity)  || 0;
    sumWeight += Number(r.weight)    || 0;
  });
  document.getElementById('vol-sum-count').textContent  = Dist.num(sumCount);
  document.getElementById('vol-sum-qty').textContent    = Dist.num(sumQty);
  document.getElementById('vol-sum-weight').textContent = Dist.num(sumWeight);
  document.getElementById('vol-tfoot').style.display    = '';

  renderPagination();
}

/* ── 페이지네이션 ────────────────────────────────── */
function renderPagination() {
  var total = Math.ceil(filteredRows.length / PAGE_SIZE);
  var el    = document.getElementById('vol-pagination');
  if (total <= 1) { el.innerHTML = ''; return; }

  var range = pageRange(currentPage, total, 10);
  var html  = '';
  html += pgBtn('«', 1, currentPage === 1);
  html += pgBtn('‹', currentPage - 1, currentPage === 1);
  if (range[0] > 1) html += '<span class="pg-ellipsis">…</span>';
  range.forEach(function (p) {
    html += '<button class="pg-btn' + (p === currentPage ? ' is-active' : '')
          + '" onclick="gotoPage(' + p + ')">' + p + '</button>';
  });
  if (range[range.length - 1] < total) html += '<span class="pg-ellipsis">…</span>';
  html += pgBtn('›', currentPage + 1, currentPage === total);
  html += pgBtn('»', total, currentPage === total);
  el.innerHTML = html;
}

function pgBtn(label, page, disabled) {
  return '<button class="pg-btn" onclick="gotoPage(' + page + ')"'
       + (disabled ? ' disabled' : '') + '>' + label + '</button>';
}

function pageRange(cur, total, max) {
  var half  = Math.floor(max / 2);
  var start = Math.max(1, cur - half);
  var end   = Math.min(total, start + max - 1);
  if (end - start + 1 < max) start = Math.max(1, end - max + 1);
  var arr = [];
  for (var i = start; i <= end; i++) arr.push(i);
  return arr;
}

function gotoPage(p) {
  var total = Math.ceil(filteredRows.length / PAGE_SIZE);
  if (p < 1 || p > total) return;
  currentPage = p;
  renderPage();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

/* ── 유틸 ────────────────────────────────────────── */
function unique(arr, key) {
  var seen = {}, result = [];
  arr.forEach(function (r) {
    if (r[key] != null && r[key] !== '' && !seen[r[key]]) {
      seen[r[key]] = true; result.push(r[key]);
    }
  });
  return result;
}

function optHtml(val, label) {
  return '<option value="' + val + '">' + label + '</option>';
}
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
