<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'unfit-produce');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.tbl-unfit { width: 100%; border-collapse: collapse; }
.tbl-unfit th {
  background: var(--clr-primary);
  color: #fff;
  padding: 11px 12px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid var(--clr-primary-dk);
  text-align: center;
  white-space: nowrap;
}
.tbl-unfit td {
  border: 1px solid var(--clr-border);
  padding: 10px 12px;
  font-size: 13.5px;
  vertical-align: middle;
  text-align: center;
}
.tbl-unfit td.left { text-align: left; }
.tbl-unfit tbody tr:hover td { background: #f9fcf9; }
.tbl-wrap { overflow-x: auto; }
.result-fail    { color: #e53935; font-weight: 700; }
.result-pass    { color: #2e7d32; font-weight: 700; }
.result-caution { color: #e65100; font-weight: 700; }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">부적합농산물공시</h2>

    <p style="font-size:13.5px; color:var(--clr-text-sub); line-height:1.7; margin-bottom:20px">
      농산물 안전성 검사 결과 부적합 판정을 받은 품목을 공시합니다.
      해당 품목은 즉시 출하 중지 및 관련 기관에 통보되었습니다.
    </p>

    <div class="dev-notice" id="dev-notice">
      ℹ️ API 연결 전 테스트 데이터입니다.
    </div>

    <div class="dist-filter">
      <span class="filter-label">조회 연도</span>
      <div class="filter-tabs" id="year-tabs"></div>
      <span class="filter-label">월</span>
      <div class="filter-tabs" id="month-tabs"></div>
      <span class="filter-label">품목</span>
      <div class="filter-tabs" id="cat-tabs">
        <button class="filter-tab is-active" data-cat="">전체</button>
        <button class="filter-tab" data-cat="과일">과일</button>
        <button class="filter-tab" data-cat="채소">채소</button>
        <button class="filter-tab" data-cat="기타">기타</button>
      </div>
    </div>

    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>목록을 불러오는 중...</span>
    </div>

    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">목록을 불러오는 데 실패했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadData()">다시 시도</button>
    </div>

    <div id="data-wrap" style="display:none">
      <div class="tbl-wrap">
        <table class="tbl-unfit">
          <thead>
            <tr>
              <th style="width:50px">번호</th>
              <th style="min-width:130px">품목명</th>
              <th style="width:80px">분류</th>
              <th style="min-width:110px">생산지</th>
              <th style="min-width:160px">부적합 사유</th>
              <th style="width:90px">검사 결과</th>
              <th style="width:110px">공시일자</th>
            </tr>
          </thead>
          <tbody id="data-tbody"></tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<script>
(function () {
  var API_BASE = '<?= API_URL ?>';
  var filter   = { year: String(new Date().getFullYear()), month: 'all', cat: '' };

  var DUMMY = [
    {id:8, name:'딸기',       category:'과일', origin:'충남 논산', reason:'농약 잔류 (사이퍼메트린 기준 초과)', result:'부적합', pub_date:'2025-05-12'},
    {id:7, name:'상추',       category:'채소', origin:'경기 이천', reason:'농약 잔류 (클로르피리포스 검출)',   result:'부적합', pub_date:'2025-04-28'},
    {id:6, name:'오이',       category:'채소', origin:'전북 정읍', reason:'농약 잔류 (디페노코나졸 기준 초과)',result:'부적합', pub_date:'2025-04-10'},
    {id:5, name:'사과 (홍로)',category:'과일', origin:'경북 영주', reason:'농약 잔류 (이미다클로프리드 검출)',  result:'주의',   pub_date:'2025-03-22'},
    {id:4, name:'고추',       category:'기타', origin:'충북 음성', reason:'농약 잔류 (스피노사드 기준 초과)',   result:'부적합', pub_date:'2025-02-15'},
    {id:3, name:'깻잎',       category:'채소', origin:'경남 거창', reason:'농약 잔류 (에토펜프록스 검출)',      result:'부적합', pub_date:'2025-01-30'},
    {id:2, name:'포도',       category:'과일', origin:'경북 상주', reason:'농약 잔류 (아세타미프리드 기준 초과)',result:'주의',  pub_date:'2025-01-08'},
    {id:1, name:'시금치',     category:'채소', origin:'전남 나주', reason:'농약 잔류 (클로르피리포스 기준 초과)',result:'부적합',pub_date:'2024-12-20'},
  ];

  function init() {
    buildYearTabs();
    buildMonthTabs();
    initCatTabs();
    loadData();
  }

  function buildYearTabs() {
    var curYear = new Date().getFullYear();
    var html = '';
    for (var y = curYear; y >= curYear - 2; y--) {
      html += '<button class="filter-tab' + (String(y) === filter.year ? ' is-active' : '') + '" data-year="' + y + '">' + y + '년</button>';
    }
    var wrap = document.getElementById('year-tabs');
    wrap.innerHTML = html;
    wrap.querySelectorAll('.filter-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        wrap.querySelectorAll('.filter-tab').forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        filter.year = btn.dataset.year;
        loadData();
      });
    });
  }

  function buildMonthTabs() {
    var months = ['전체','1월','2월','3월','4월','5월','6월','7월','8월','9월','10월','11월','12월'];
    var vals   = ['all','01','02','03','04','05','06','07','08','09','10','11','12'];
    var html   = '';
    months.forEach(function (m, i) {
      html += '<button class="filter-tab' + (vals[i] === filter.month ? ' is-active' : '') + '" data-month="' + vals[i] + '">' + m + '</button>';
    });
    var wrap = document.getElementById('month-tabs');
    wrap.innerHTML = html;
    wrap.querySelectorAll('.filter-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        wrap.querySelectorAll('.filter-tab').forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        filter.month = btn.dataset.month;
        loadData();
      });
    });
  }

  function initCatTabs() {
    var wrap = document.getElementById('cat-tabs');
    wrap.querySelectorAll('.filter-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        wrap.querySelectorAll('.filter-tab').forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        filter.cat = btn.dataset.cat;
        loadData();
      });
    });
  }

  window.loadData = function () {
    showSpinner();
    hideError();
    document.getElementById('data-wrap').style.display = 'none';

    var url = API_BASE + '/api/v1/support/unfit-produce?year=' + filter.year;
    if (filter.month !== 'all') url += '&month=' + filter.month;
    if (filter.cat)             url += '&category=' + encodeURIComponent(filter.cat);

    fetch(url)
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (res) {
        document.getElementById('dev-notice').style.display = 'none';
        render(res.data || []);
      })
      .catch(function () {
        document.getElementById('dev-notice').style.display = 'flex';
        var rows = DUMMY.filter(function (d) {
          var parts = d.pub_date.split('-');
          if (parts[0] !== filter.year) return false;
          if (filter.month !== 'all' && parts[1] !== filter.month) return false;
          if (filter.cat && d.category !== filter.cat) return false;
          return true;
        });
        render(rows);
      });
  };

  function render(rows) {
    hideSpinner();
    var tbody = document.getElementById('data-tbody');

    if (!rows.length) {
      tbody.innerHTML = '<tr><td colspan="7" class="no-data">해당 조건에 공시된 부적합 농산물이 없습니다.</td></tr>';
      document.getElementById('data-wrap').style.display = 'block';
      return;
    }

    var catMap = {과일:'cat-badge-fruit', 채소:'cat-badge-veg', 기타:'cat-badge-etc'};
    var html   = '';
    rows.forEach(function (r, i) {
      var resCls = r.result === '부적합' ? 'result-fail' : r.result === '주의' ? 'result-caution' : 'result-pass';
      html += '<tr>'
        + '<td>' + (i + 1) + '</td>'
        + '<td class="left">' + esc(r.name) + '</td>'
        + '<td><span class="cat-badge ' + (catMap[r.category] || '') + '">' + esc(r.category) + '</span></td>'
        + '<td>' + esc(r.origin) + '</td>'
        + '<td class="left">' + esc(r.reason) + '</td>'
        + '<td class="' + resCls + '">' + esc(r.result) + '</td>'
        + '<td>' + r.pub_date + '</td>'
        + '</tr>';
    });
    tbody.innerHTML = html;
    document.getElementById('data-wrap').style.display = 'block';
  }

  function showSpinner() { document.getElementById('spinner').style.display = 'flex'; }
  function hideSpinner() { document.getElementById('spinner').style.display = 'none'; }
  function hideError()   { document.getElementById('page-error').style.display = 'none'; }
  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  }

  init();
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
