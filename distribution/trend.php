<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'trend');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.trend-controls {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 12px 20px;
  padding: 14px 18px;
  background: var(--clr-bg);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  margin-bottom: 20px;
}
.trend-select {
  padding: 7px 12px;
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  font-size: 13.5px;
  font-family: inherit;
  color: var(--clr-text);
  background: #fff;
  cursor: pointer;
  min-width: 160px;
}
.trend-select:focus { outline: none; border-color: var(--clr-primary); }
.chart-box {
  position: relative;
  background: #fff;
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  padding: 20px 16px 12px;
  margin-bottom: 20px;
}
.chart-box canvas { max-height: 320px; }
.trend-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
.trend-table th {
  background: var(--clr-primary);
  color: #fff;
  border: 1px solid var(--clr-primary-dk);
  padding: 9px 14px;
  font-size: 13px;
  text-align: center;
  white-space: nowrap;
}
.trend-table td {
  border: 1px solid var(--clr-border);
  padding: 8px 14px;
  font-size: 13.5px;
  text-align: right;
}
.trend-table td:first-child { text-align: center; color: var(--clr-text-sub); }
.trend-table tbody tr:hover td { background: #f9fcf9; }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">품목별동향</h2>

    <div class="dev-notice" id="dev-notice">
      📊 API 연결 전 테스트 데이터입니다.
    </div>

    <!-- 컨트롤 -->
    <div class="trend-controls">
      <span class="filter-label">품목 선택</span>
      <select class="trend-select" id="item-select"></select>
      <span class="filter-label">조회 기간</span>
      <div class="filter-tabs" id="days-tabs">
        <button class="filter-tab is-active" data-val="7">7일</button>
        <button class="filter-tab" data-val="14">14일</button>
        <button class="filter-tab" data-val="30">30일</button>
      </div>
    </div>

    <!-- 로딩 -->
    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>동향 데이터를 불러오는 중...</span>
    </div>

    <!-- 에러 -->
    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">데이터를 불러오는 데 실패했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadTrend()">다시 시도</button>
    </div>

    <!-- 차트 + 테이블 -->
    <div id="trend-body" style="display:none">
      <div class="chart-box">
        <canvas id="trend-chart"></canvas>
      </div>
      <div style="overflow-x:auto">
        <table class="trend-table">
          <thead>
            <tr>
              <th>날짜</th>
              <th>평균 가격</th>
              <th>전일 대비</th>
            </tr>
          </thead>
          <tbody id="trend-tbody"></tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/config.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/distribution.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
/* ── 더미 데이터 생성 ──────────────────────────────────── */
var ITEMS_META = {
  '사과 (후지)': { base: 40000, unit: '10kg' },
  '배 (원황)':   { base: 54000, unit: '15kg' },
  '배추':         { base: 4200,  unit: '포기' },
  '대파':         { base: 3000,  unit: 'kg'  },
  '마늘':         { base: 8200,  unit: 'kg'  },
  '고추 (청양)':  { base: 11500, unit: 'kg'  },
};

function makeDummy(item, days) {
  var meta = ITEMS_META[item];
  var rows = [];
  for (var i = days - 1; i >= 0; i--) {
    var d    = new Date();
    d.setDate(d.getDate() - i);
    var date = d.toISOString().split('T')[0];
    var rand = (Math.random() - 0.48) * meta.base * 0.04;
    var prev = rows.length ? rows[rows.length - 1].price : meta.base;
    var p    = Math.max(100, Math.round(prev + rand));
    rows.push({ trend_date: date, price: p, unit: meta.unit });
  }
  return rows;
}

var chartInst = null;
var currentItem = Object.keys(ITEMS_META)[0];
var currentDays = 7;

/* ── 초기화 ─────────────────────────────────────────────── */
(function init() {
  var sel = document.getElementById('item-select');
  Object.keys(ITEMS_META).forEach(function(name) {
    var opt = document.createElement('option');
    opt.value = name;
    opt.textContent = name + ' (' + ITEMS_META[name].unit + ')';
    sel.appendChild(opt);
  });
  sel.addEventListener('change', function() {
    currentItem = this.value;
    loadTrend();
  });

  Dist.initTabs('#days-tabs', function(val) {
    currentDays = parseInt(val, 10);
    loadTrend();
  });

  Dist.showDevNotice();
  loadTrend();
}());

/* ── 데이터 로드 ─────────────────────────────────────────── */
function loadTrend() {
  Dist.hideError(); Dist.showSpinner();
  document.getElementById('trend-body').style.display = 'none';

  Dist.apiFetch('/api/prices/trend', { item: currentItem, days: currentDays })
    .then(function(res) { renderTrend(res.data || []); })
    .catch(function()   { renderTrend(makeDummy(currentItem, currentDays)); });
}

/* ── 렌더 ───────────────────────────────────────────────── */
function renderTrend(rows) {
  Dist.hideSpinner();
  if (!rows || rows.length === 0) {
    Dist.showError('조회된 데이터가 없습니다.');
    return;
  }

  var labels = rows.map(function(r) { return r.trend_date.slice(5); }); // MM-DD
  var prices = rows.map(function(r) { return r.price; });
  var unit   = rows[0].unit || '';

  /* Chart.js 갱신 */
  var ctx = document.getElementById('trend-chart').getContext('2d');
  if (chartInst) chartInst.destroy();
  chartInst = new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: currentItem + ' (' + unit + ')',
        data: prices,
        borderColor: '#1a5c2a',
        backgroundColor: 'rgba(26,92,42,.08)',
        borderWidth: 2,
        pointBackgroundColor: '#1a5c2a',
        pointRadius: 4,
        pointHoverRadius: 6,
        tension: 0.3,
        fill: true,
      }],
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(ctx) {
              return ' ' + Dist.num(ctx.parsed.y) + '원 / ' + unit;
            },
          },
        },
      },
      scales: {
        y: {
          ticks: {
            callback: function(v) { return Dist.num(v) + '원'; },
            font: { size: 11 },
          },
          grid: { color: '#f0f0f0' },
        },
        x: { ticks: { font: { size: 11 } }, grid: { display: false } },
      },
    },
  });

  /* 테이블 (날짜 내림차순) */
  var reversed = rows.slice().reverse();
  var html = '';
  reversed.forEach(function(r, i) {
    var prev  = reversed[i + 1];
    var diff  = prev ? r.price - prev.price : 0;
    var cls   = diff > 0 ? 'chg-up' : diff < 0 ? 'chg-dn' : 'chg-em';
    var arrow = diff > 0 ? '▲ ' : diff < 0 ? '▼ ' : '– ';
    html += '<tr>'
      + '<td>' + r.trend_date + '</td>'
      + '<td><strong>' + Dist.num(r.price) + '원</strong></td>'
      + '<td class="' + cls + '">' + (diff !== 0 ? arrow + Dist.num(Math.abs(diff)) + '원' : '–') + '</td>'
      + '</tr>';
  });
  document.getElementById('trend-tbody').innerHTML = html;
  document.getElementById('trend-body').style.display = 'block';
}
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
