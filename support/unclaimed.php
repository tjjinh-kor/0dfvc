<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'unclaimed');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.tbl-unclaimed { width: 100%; border-collapse: collapse; }
.tbl-unclaimed th {
  background: var(--clr-primary);
  color: #fff;
  padding: 11px 12px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid var(--clr-primary-dk);
  text-align: center;
  white-space: nowrap;
}
.tbl-unclaimed td {
  border: 1px solid var(--clr-border);
  padding: 10px 12px;
  font-size: 13.5px;
  vertical-align: middle;
  text-align: center;
}
.tbl-unclaimed td.left { text-align: left; }
.tbl-unclaimed tbody tr:hover td { background: #f9fcf9; }
.tbl-wrap { overflow-x: auto; }
.deadline-near { color: #e53935; font-weight: 700; }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">미수령상품대공시</h2>

    <p style="font-size:13.5px; color:var(--clr-text-sub); line-height:1.7; margin-bottom:20px">
      경매를 통해 낙찰되었으나 수령되지 않은 상품 목록입니다.
      수령기한 내에 담당자(<strong style="color:var(--clr-text)">042-610-3400</strong>)에게 연락하여 수령해 주시기 바랍니다.
    </p>

    <div class="dev-notice" id="dev-notice">
      ℹ️ API 연결 전 테스트 데이터입니다.
    </div>

    <div class="dist-filter">
      <span class="filter-label">조회 연도</span>
      <div class="filter-tabs" id="year-tabs"></div>
      <span class="filter-label">월</span>
      <div class="filter-tabs" id="month-tabs"></div>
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
        <table class="tbl-unclaimed">
          <thead>
            <tr>
              <th style="width:50px">번호</th>
              <th style="min-width:160px">상품명</th>
              <th style="width:80px">품목</th>
              <th style="width:100px">낙찰일</th>
              <th style="width:130px">수령기한</th>
              <th style="width:100px">금액</th>
              <th style="width:90px">담당자</th>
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
  var filter   = { year: String(new Date().getFullYear()), month: 'all' };

  var DUMMY = [
    {id:7, product:'사과 (후지) 10kg×50',        category:'과일', auction_date:'2025-05-20', deadline:'2025-06-03', amount:210000, manager:'김경매'},
    {id:6, product:'배추 포기×200',               category:'채소', auction_date:'2025-05-18', deadline:'2025-06-01', amount: 90000, manager:'이출하'},
    {id:5, product:'포도 (샤인머스캣) 4kg×30',   category:'과일', auction_date:'2025-04-30', deadline:'2025-05-14', amount:144000, manager:'박중도'},
    {id:4, product:'무 개×500',                   category:'채소', auction_date:'2025-04-15', deadline:'2025-04-29', amount: 45000, manager:'이출하'},
    {id:3, product:'고추 (청양) 10kg×20',         category:'기타', auction_date:'2025-03-22', deadline:'2025-04-05', amount:120000, manager:'김경매'},
    {id:2, product:'감귤 5kg×100',                category:'과일', auction_date:'2025-02-10', deadline:'2025-02-24', amount:180000, manager:'박중도'},
    {id:1, product:'시금치 4kg×80',               category:'채소', auction_date:'2025-01-05', deadline:'2025-01-19', amount: 96000, manager:'이출하'},
  ];

  var TODAY = new Date();

  function init() {
    buildYearTabs();
    buildMonthTabs();
    loadData();
  }

  function buildYearTabs() {
    var curYear = TODAY.getFullYear();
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

  window.loadData = function () {
    showSpinner();
    hideError();
    document.getElementById('data-wrap').style.display = 'none';

    var url = API_BASE + '/api/v1/support/unclaimed?year=' + filter.year;
    if (filter.month !== 'all') url += '&month=' + filter.month;

    fetch(url)
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (res) {
        document.getElementById('dev-notice').style.display = 'none';
        render(res.data || []);
      })
      .catch(function () {
        document.getElementById('dev-notice').style.display = 'flex';
        var rows = DUMMY.filter(function (d) {
          var parts = d.auction_date.split('-');
          if (parts[0] !== filter.year) return false;
          return filter.month === 'all' || parts[1] === filter.month;
        });
        render(rows);
      });
  };

  function render(rows) {
    hideSpinner();
    var tbody = document.getElementById('data-tbody');

    if (!rows.length) {
      tbody.innerHTML = '<tr><td colspan="7" class="no-data">해당 기간에 미수령 상품이 없습니다.</td></tr>';
      document.getElementById('data-wrap').style.display = 'block';
      return;
    }

    var html = '';
    rows.forEach(function (r, i) {
      var deadlineDate = new Date(r.deadline);
      var daysLeft     = Math.ceil((deadlineDate - TODAY) / 86400000);
      var dlCls        = (daysLeft >= 0 && daysLeft <= 7) ? ' class="deadline-near"' : '';
      var dlSuffix     = daysLeft >= 0
        ? ' <small style="color:inherit">(' + daysLeft + '일 남음)</small>'
        : ' <small style="color:#999">(기한 초과)</small>';

      html += '<tr>'
        + '<td>' + (i + 1) + '</td>'
        + '<td class="left">' + esc(r.product) + '</td>'
        + '<td>' + esc(r.category) + '</td>'
        + '<td>' + r.auction_date + '</td>'
        + '<td' + dlCls + '>' + r.deadline + dlSuffix + '</td>'
        + '<td>' + Number(r.amount).toLocaleString() + '원</td>'
        + '<td>' + esc(r.manager) + '</td>'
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
