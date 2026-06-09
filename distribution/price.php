<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'price');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/distribution.css">
<style>
/* ── 필터 카드 ──────────────────────────────────── */
.price-filter.dist-filter {
  align-items: flex-end;
  padding: 20px 24px;
  gap: 10px 12px;
  background: #fff;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  box-shadow: 0 1px 4px rgba(0,0,0,.06);
  margin-bottom: 20px;
}
.price-filter .filter-group {
  display: inline-flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 5px;
}
.price-filter .filter-label {
  font-size: 12px;
  font-weight: 600;
  color: #666;
  white-space: nowrap;
  letter-spacing: -.01em;
}
.price-filter .filter-date,
.price-filter .filter-select {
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
.price-filter .filter-date   { width: 132px; }
.price-filter .filter-select { min-width: 96px; }
.price-filter .filter-date:focus,
.price-filter .filter-select:focus { outline: none; border-color: var(--clr-primary); background: #fff; }
.price-filter .filter-btn {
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
.price-filter .filter-btn:hover { background: var(--clr-primary); }

@media (max-width: 768px) {
  .price-filter.dist-filter { padding: 14px 16px; gap: 10px; }
  .price-filter .filter-date { width: 120px; }
  .price-filter .filter-select { min-width: 82px; }
  .price-filter .filter-btn { padding: 0 24px; }
}
@media (max-width: 480px) {
  .price-filter .filter-date { width: 108px; font-size: 13px; }
  .price-filter .filter-select { font-size: 13px; }
}

/* ── 건수 표시 ───────────────────────────────────── */
.price-meta {
  display: none;
  font-size: 13px;
  color: #999;
  margin-bottom: 10px;
  text-align: right;
  padding-right: 2px;
}
.price-meta strong { color: var(--clr-primary); font-weight: 700; font-size: 14px; }

/* ── 테이블 래퍼: 카드형 ─────────────────────────── */
#price-wrap {
  border: 1px solid #e4e4e4;
  border-radius: 10px;
  overflow: auto;           /* 모바일 가로 스크롤 + 모서리 클리핑 */
  box-shadow: 0 2px 12px rgba(0,0,0,.06);
}

/* ── 조회 필요 안내 영역 ─────────────────────────── */
.price-pending {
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
.price-pending p { margin: 0; }

/* ── 컬럼 너비 ───────────────────────────────────── */
.tbl-price col.c-name  { width: auto; min-width: 130px; }
.tbl-price col.c-wt    { width: 80px; }
.tbl-price col.c-price { width: 115px; }
.tbl-price col.c-kg    { width: 125px; }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">시세현황</h2>

    <!-- 필터 -->
    <div class="dist-filter price-filter">
      <span class="filter-group">
        <label class="filter-label" for="filter-date">검색일</label>
        <input type="date" class="filter-date" id="filter-date">
      </span>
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
        <label class="filter-label" for="filter-sect">품종</label>
        <select class="filter-select" id="filter-sect">
          <option value="">전체</option>
        </select>
      </span>
      <button class="filter-btn" onclick="loadPrices()">조회</button>
    </div>

    <!-- 로딩 스피너 -->
    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>조회 중...</span>
    </div>

    <!-- 조회 필요 안내 -->
    <div class="price-pending" id="price-pending" style="display:none">
      <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#bbb" stroke-width="1.5">
        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
      </svg>
      <p id="price-pending-msg">조회 버튼을 눌러주세요.</p>
    </div>

    <!-- 에러 -->
    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">자료 조회 중 오류가 발생했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadPrices()">다시 시도</button>
    </div>

    <!-- 건수 -->
    <div class="price-meta" id="price-meta"></div>

    <!-- 테이블 -->
    <div class="tbl-wrap" id="price-wrap" style="display:none">
      <table class="tbl-price" id="price-table">
        <colgroup>
          <col class="c-name">
          <col class="c-wt">
          <col class="c-price">
          <col class="c-price">
          <col class="c-price">
          <col class="c-kg">
        </colgroup>
        <thead>
          <tr>
            <th style="text-align:left">품종</th>
            <th>중량</th>
            <th>최고가</th>
            <th>최저가</th>
            <th>평균단가</th>
            <th>KG평균단가</th>
          </tr>
        </thead>
        <tbody id="price-tbody"></tbody>
      </table>
    </div>

    <!-- 페이지네이션 -->
    <div class="price-pagination" id="price-pagination"></div>

  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/config.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/distribution.js"></script>
<script>
var allRows      = [];   /* API 전체 데이터 (현재 날짜 기준) */
var filteredRows = [];   /* 클라이언트 필터 적용 후 */
var currentPage  = 1;
var PAGE_SIZE    = 15;

/* ── 초기화 ───────────────────────────────────────── */
(function init() {
  document.getElementById('filter-date').value = Dist.today();

  /* 검색일 변경 → 전체 초기화 + 조회 요청 안내 */
  document.getElementById('filter-date').addEventListener('change', function () {
    allRows      = [];
    filteredRows = [];
    resetSubFilters();       /* 과채구분/품목/품종 드롭다운 초기화 */
    clearGrid();
    showPending('검색일이 변경되었습니다. 조회 버튼을 눌러주세요.');
  });

  /* 과채구분 변경 → 품목/품종 재구성(기존 데이터 기반) + 그리드 초기화 */
  document.getElementById('filter-cat').addEventListener('change', function () {
    var cat = this.value;
    var sub = cat ? allRows.filter(function (r) { return r.category === cat; }) : allRows;
    rebuildItemSelect(sub);
    rebuildSectSelect(sub);
    clearGrid();
    showPending('검색조건이 변경되었습니다. 조회 버튼을 눌러주세요.');
  });

  /* 품목 변경 → 품종 재구성 + 그리드 초기화 */
  document.getElementById('filter-item').addEventListener('change', function () {
    var cat  = document.getElementById('filter-cat').value;
    var item = this.value;
    var sub  = allRows.filter(function (r) {
      return (!cat || r.category === cat) && (!item || r.divi_name === item);
    });
    rebuildSectSelect(sub);
    clearGrid();
    showPending('검색조건이 변경되었습니다. 조회 버튼을 눌러주세요.');
  });

  /* 품종 변경 → 그리드 초기화 */
  document.getElementById('filter-sect').addEventListener('change', function () {
    clearGrid();
    showPending('검색조건이 변경되었습니다. 조회 버튼을 눌러주세요.');
  });

  /* 초기 자동 조회 */
  loadPrices();
}());

/* ── 상태 헬퍼 ────────────────────────────────────── */

/* 그리드·건수·페이지 숨김 및 데이터 초기화 */
function clearGrid() {
  filteredRows  = [];
  currentPage   = 1;
  document.getElementById('price-wrap').style.display    = 'none';
  document.getElementById('price-pagination').innerHTML  = '';
  document.getElementById('price-meta').style.display    = 'none';
  document.getElementById('price-tbody').innerHTML       = '';
}

/* 조회 필요 안내 표시 */
function showPending(msg) {
  Dist.hideError();
  Dist.hideSpinner();
  document.getElementById('price-pending-msg').textContent = msg || '조회 버튼을 눌러주세요.';
  document.getElementById('price-pending').style.display   = 'flex';
}

/* 조회 필요 안내 숨김 */
function hidePending() {
  document.getElementById('price-pending').style.display = 'none';
}

/* 과채구분/품목/품종 드롭다운을 "전체"만 남기고 초기화 */
function resetSubFilters() {
  ['filter-cat', 'filter-item', 'filter-sect'].forEach(function (id) {
    document.getElementById(id).innerHTML = optHtml('', '전체');
  });
}

/* ── API 호출 ─────────────────────────────────────── */
function loadPrices() {
  var date = document.getElementById('filter-date').value;

  hidePending();
  Dist.hideError();
  clearGrid();
  Dist.showSpinner();

  console.log('[시세현황] 요청:', AppConfig.API_BASE + '/api/prices?date=' + date);

  Dist.apiFetch('/api/prices', { date: date })
    .then(function (res) {
      console.log('[시세현황] 응답:', res);
      Dist.hideSpinner();

      if (!res.success) {
        clearGrid();
        Dist.showError(res.message || '자료 조회 중 오류가 발생했습니다.');
        return;
      }

      allRows = res.data || [];
      populateDropdowns();   /* 조회 결과 기반으로 드롭다운 재구성 */
      applyFilters();        /* 현재 선택된 조건으로 클라이언트 필터 */
    })
    .catch(function (err) {
      Dist.hideSpinner();
      clearGrid();
      console.error('[시세현황] 오류:', err);
      Dist.showError('자료 조회 중 오류가 발생했습니다.');
    });
}

/* ── 드롭다운 재구성 (조회 후 실행) ─────────────────
 *  과채구분 → 품목 → 품종 계층 순서로 필터링해서 재구성
 *  populateDropdowns 는 항상 현재 선택값을 기준으로 하위 목록을 좁혀야 함 */
function populateDropdowns() {
  rebuildCatSelect();

  /* 현재 과채구분으로 품목 범위 좁히기 */
  var cat    = document.getElementById('filter-cat').value;
  var catSub = cat ? allRows.filter(function (r) { return r.category === cat; }) : allRows;
  rebuildItemSelect(catSub);

  /* 현재 품목으로 품종 범위 좁히기 */
  var item    = document.getElementById('filter-item').value;
  var itemSub = catSub.filter(function (r) { return !item || r.divi_name === item; });
  rebuildSectSelect(itemSub);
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
  var vals = unique(source, 'divi_name');
  sel.innerHTML = optHtml('', '전체') + vals.map(function (v) { return optHtml(v, v); }).join('');
  sel.value = vals.indexOf(prev) !== -1 ? prev : '';
}

function rebuildSectSelect(source) {
  var sel  = document.getElementById('filter-sect');
  var prev = sel.value;
  var vals = unique(source, 'sect_name');
  sel.innerHTML = optHtml('', '전체') + vals.map(function (v) { return optHtml(v, v); }).join('');
  sel.value = vals.indexOf(prev) !== -1 ? prev : '';
}

/* ── 클라이언트 필터 적용 (API 조회 후 전용) ─────────  */
function applyFilters() {
  var cat  = document.getElementById('filter-cat').value;
  var item = document.getElementById('filter-item').value;
  var sect = document.getElementById('filter-sect').value;

  filteredRows = allRows.filter(function (r) {
    return (!cat  || r.category  === cat)
        && (!item || r.divi_name === item)
        && (!sect || r.sect_name === sect);
  });

  currentPage = 1;
  renderPrices();
}

/* ── 테이블 렌더 ──────────────────────────────────── */
function renderPrices() {
  var metaEl = document.getElementById('price-meta');
  metaEl.innerHTML = '총 <strong>' + filteredRows.length + '</strong>건';
  metaEl.style.display = 'block';

  if (!filteredRows.length) {
    document.getElementById('price-tbody').innerHTML =
      '<tr><td colspan="6" class="no-data">조회된 자료가 없습니다.</td></tr>';
    document.getElementById('price-wrap').style.display = 'block';
    return;
  }

  renderPage();
}

function renderPage() {
  var start    = (currentPage - 1) * PAGE_SIZE;
  var pageRows = filteredRows.slice(start, start + PAGE_SIZE);
  var html     = '';

  pageRows.forEach(function (r) {
    html += '<tr>'
      + '<td class="txt">' + (r.sect_name || '-') + '</td>'
      + '<td class="num">' + (r.weight != null ? r.weight : '-') + 'kg</td>'
      + '<td class="num">' + Dist.num(r.max_price) + ' 원</td>'
      + '<td class="num">' + Dist.num(r.min_price) + ' 원</td>'
      + '<td class="num">' + Dist.num(r.avg_price) + ' 원</td>'
      + '<td class="num">' + Dist.num(r.kg_price)  + ' 원</td>'
      + '</tr>';
  });

  document.getElementById('price-tbody').innerHTML    = html;
  document.getElementById('price-wrap').style.display = 'block';
  renderPagination();
}

/* ── 페이지네이션 ─────────────────────────────────── */
function renderPagination() {
  var total = Math.ceil(filteredRows.length / PAGE_SIZE);
  var el    = document.getElementById('price-pagination');
  if (total <= 1) { el.innerHTML = ''; return; }

  var range = pageRange(currentPage, total, 10);
  var html  = '';

  html += pgBtn('«', 1,               currentPage === 1);
  html += pgBtn('‹', currentPage - 1, currentPage === 1);
  if (range[0] > 1) html += '<span class="pg-ellipsis">…</span>';
  range.forEach(function (p) {
    html += '<button class="pg-btn' + (p === currentPage ? ' is-active' : '')
          + '" onclick="gotoPage(' + p + ')">' + p + '</button>';
  });
  if (range[range.length - 1] < total) html += '<span class="pg-ellipsis">…</span>';
  html += pgBtn('›', currentPage + 1, currentPage === total);
  html += pgBtn('»', total,           currentPage === total);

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
      seen[r[key]] = true;
      result.push(r[key]);
    }
  });
  return result;
}

function optHtml(val, label) {
  return '<option value="' + val + '">' + label + '</option>';
}
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
