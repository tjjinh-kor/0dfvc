<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'notice');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.notice-search {
  display: flex;
  gap: 8px;
  margin-bottom: 20px;
}
.notice-search input {
  flex: 1;
  padding: 9px 14px;
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  font-size: 14px;
  font-family: inherit;
  transition: border-color var(--ease);
}
.notice-search input:focus { outline: none; border-color: var(--clr-primary); }
.tbl-notice { width: 100%; border-collapse: collapse; }
.tbl-notice th {
  background: var(--clr-primary);
  color: #fff;
  padding: 11px 12px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid var(--clr-primary-dk);
  white-space: nowrap;
  text-align: center;
}
.tbl-notice td {
  border: 1px solid var(--clr-border);
  padding: 11px 12px;
  font-size: 13.5px;
  vertical-align: middle;
}
.tbl-notice tbody tr:hover td { background: #f9fcf9; cursor: pointer; }
.tbl-notice td.num   { text-align: center; color: var(--clr-text-sub); }
.tbl-notice td.date  { text-align: center; color: var(--clr-text-sub); white-space: nowrap; }
.tbl-notice td.views { text-align: center; color: var(--clr-text-sub); }
.tbl-notice td.title a { color: var(--clr-text); text-decoration: none; }
.tbl-notice td.title a:hover { color: var(--clr-primary); text-decoration: underline; }
.notice-pin {
  display: inline-block;
  padding: 2px 8px;
  font-size: 11px;
  font-weight: 700;
  background: var(--clr-primary);
  color: #fff;
  border-radius: 10px;
  margin-right: 6px;
  vertical-align: middle;
}
.pagination {
  display: flex;
  justify-content: center;
  gap: 4px;
  margin-top: 24px;
}
.pg-btn {
  min-width: 36px;
  height: 36px;
  padding: 0 10px;
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  background: var(--clr-white);
  font-size: 13px;
  color: var(--clr-text-sub);
  cursor: pointer;
  font-family: inherit;
  transition: all var(--ease);
}
.pg-btn:hover:not(:disabled) { border-color: var(--clr-primary); color: var(--clr-primary); }
.pg-btn.is-active { background: var(--clr-primary); border-color: var(--clr-primary); color: #fff; font-weight: 700; }
.pg-btn:disabled { opacity: .4; cursor: default; pointer-events: none; }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">공지사항</h2>

    <div class="dev-notice" id="dev-notice">
      ℹ️ API 연결 전 테스트 데이터입니다.
    </div>

    <form class="notice-search" id="search-form" onsubmit="return false;">
      <input type="text" id="search-input" placeholder="제목 또는 내용으로 검색" maxlength="100" autocomplete="off">
      <button type="submit" class="btn btn-primary" onclick="doSearch()">검색</button>
    </form>

    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>공지사항을 불러오는 중...</span>
    </div>

    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">공지사항을 불러오는 데 실패했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadNotices()">다시 시도</button>
    </div>

    <div id="notice-wrap" style="display:none">
      <table class="tbl-notice">
        <thead>
          <tr>
            <th style="width:70px">번호</th>
            <th style="text-align:left; padding-left:16px">제목</th>
            <th style="width:120px">날짜</th>
            <th style="width:80px">조회수</th>
          </tr>
        </thead>
        <tbody id="notice-tbody"></tbody>
      </table>
      <div class="pagination" id="pagination"></div>
    </div>

  </div>
</div>

<script>
(function () {
  var API_BASE  = '<?= API_URL ?>';
  var PER_PAGE  = 10;
  var state     = { page: 1, q: '', total: 0 };

  var DUMMY = [
    {id:15, is_pinned:false, title:'2025년 설 연휴 영업 안내',                    date:'2025-01-10', views:312},
    {id:14, is_pinned:false, title:'전자송품장 시스템 점검 안내 (1월 18일)',      date:'2025-01-05', views:214},
    {id:13, is_pinned:false, title:'2024년 연말 결산 경매 일정 안내',             date:'2024-12-20', views:487},
    {id:12, is_pinned:false, title:'홈페이지 리뉴얼 안내',                        date:'2024-12-10', views:653},
    {id:11, is_pinned:false, title:'온라인도매시장 이용 방법 안내',               date:'2024-11-25', views:328},
    {id:10, is_pinned:false, title:'2024년 추석 연휴 영업 안내',                  date:'2024-09-05', views:541},
    {id: 9, is_pinned:false, title:'경매 시간 변경 안내 (10월부터)',              date:'2024-08-30', views:392},
    {id: 8, is_pinned:false, title:'대전 도매시장 시설 보수 공사 안내',           date:'2024-07-15', views:276},
    {id: 7, is_pinned:false, title:'하절기 경매 시간 조정 안내',                  date:'2024-06-01', views:310},
    {id: 6, is_pinned:false, title:'2024년 상반기 경영공시 안내',                 date:'2024-05-20', views:198},
    {id: 5, is_pinned:false, title:'중도매인 점포 배치도 업데이트 안내',          date:'2024-04-10', views:245},
    {id: 4, is_pinned:false, title:'전자세금계산서 의무발급 안내',                date:'2024-03-05', views:389},
    {id: 3, is_pinned:false, title:'2024년 설 연휴 영업 안내',                    date:'2024-01-15', views:502},
    {id: 2, is_pinned:false, title:'시세현황 표기 방식 개선 안내',                date:'2023-12-20', views:167},
    {id: 1, is_pinned:false, title:'대전청과(주) 홈페이지 오픈 안내',             date:'2023-11-01', views:1024},
  ];

  function init() {
    loadNotices();
    document.getElementById('search-input').addEventListener('keypress', function (e) {
      if (e.key === 'Enter') doSearch();
    });
  }

  window.doSearch = function () {
    state.q    = document.getElementById('search-input').value.trim();
    state.page = 1;
    loadNotices();
  };

  window.loadNotices = function () {
    showSpinner();
    hideError();
    document.getElementById('notice-wrap').style.display = 'none';

    var url = API_BASE + '/api/v1/support/notices?page=' + state.page + '&per_page=' + PER_PAGE;
    if (state.q) url += '&q=' + encodeURIComponent(state.q);

    fetch(url)
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (res) {
        document.getElementById('dev-notice').style.display = 'none';
        state.total = res.total || 0;
        render(res.data || [], state.total);
      })
      .catch(function () {
        document.getElementById('dev-notice').style.display = 'flex';
        var filtered = DUMMY.filter(function (n) {
          return !state.q || n.title.indexOf(state.q) !== -1;
        });
        state.total = filtered.length;
        var s = (state.page - 1) * PER_PAGE;
        render(filtered.slice(s, s + PER_PAGE), state.total);
      });
  };

  window.goPage = function (p) {
    var max = Math.ceil(state.total / PER_PAGE) || 1;
    if (p < 1 || p > max) return;
    state.page = p;
    loadNotices();
    document.querySelector('.sub-content').scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  function render(rows, total) {
    hideSpinner();
    var tbody = document.getElementById('notice-tbody');

    if (!rows.length) {
      tbody.innerHTML = '<tr><td colspan="4" class="no-data">등록된 공지사항이 없습니다.</td></tr>';
      document.getElementById('pagination').innerHTML = '';
      document.getElementById('notice-wrap').style.display = 'block';
      return;
    }

    var offset = total - (state.page - 1) * PER_PAGE;
    var html   = '';
    rows.forEach(function (n, i) {
      var numCell = n.is_pinned
        ? '<span class="notice-pin">공지</span>'
        : String(offset - i);
      html += '<tr onclick="location.href=\'/support/notice-view.php?id=' + n.id + '\'">'
        + '<td class="num">' + numCell + '</td>'
        + '<td class="title"><a href="/support/notice-view.php?id=' + n.id + '">' + esc(n.title) + '</a></td>'
        + '<td class="date">'  + n.date + '</td>'
        + '<td class="views">' + Number(n.views || 0).toLocaleString() + '</td>'
        + '</tr>';
    });
    tbody.innerHTML = html;

    renderPagination(total);
    document.getElementById('notice-wrap').style.display = 'block';
  }

  function renderPagination(total) {
    var totalPages = Math.ceil(total / PER_PAGE) || 1;
    var pg         = document.getElementById('pagination');
    var html       = '';
    html += '<button class="pg-btn" onclick="goPage(' + (state.page - 1) + ')"' + (state.page <= 1 ? ' disabled' : '') + '>&#8249;</button>';
    for (var p = 1; p <= totalPages; p++) {
      html += '<button class="pg-btn' + (p === state.page ? ' is-active' : '') + '" onclick="goPage(' + p + ')">' + p + '</button>';
    }
    html += '<button class="pg-btn" onclick="goPage(' + (state.page + 1) + ')"' + (state.page >= totalPages ? ' disabled' : '') + '>&#8250;</button>';
    pg.innerHTML = html;
  }

  function showSpinner() { document.getElementById('spinner').style.display = 'flex'; }
  function hideSpinner() { document.getElementById('spinner').style.display = 'none'; }
  function hideError()   { document.getElementById('page-error').style.display = 'none'; }
  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  init();
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
