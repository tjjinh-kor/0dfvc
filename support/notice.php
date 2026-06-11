<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'notice');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/support.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">공지사항</h2>

    <form class="notice-search" id="search-form" onsubmit="return false;">
      <input type="text" id="search-input" placeholder="제목 또는 내용으로 검색" maxlength="100" autocomplete="off">
      <button type="submit" class="btn btn-primary" onclick="doSearch()">검색</button>
    </form>

    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>공지사항을 불러오는 중...</span>
    </div>

    <div class="page-error" id="page-error" style="display:none">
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

    var url = API_BASE + '/api/notice?page=' + state.page + '&per_page=' + PER_PAGE;
    if (state.q) url += '&q=' + encodeURIComponent(state.q);

    fetch(url)
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (res) {
        state.total = (res.meta && res.meta.total) || res.total || 0;
        render(res.data || [], state.total);
      })
      .catch(function () {
        hideSpinner();
        showError();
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

    var html = '';
    rows.forEach(function (n) {
      var numCell = n.is_pinned
        ? '<span class="notice-pin">공지</span>'
        : String(n.id);
      var dateStr = (n.created_at || '').substring(0, 10);
      html += '<tr onclick="location.href=\'/support/notice-view.php?id=' + n.id + '\'">'
        + '<td class="num">' + numCell + '</td>'
        + '<td class="title"><a href="/support/notice-view.php?id=' + n.id + '">' + esc(n.title) + '</a></td>'
        + '<td class="date">'  + dateStr + '</td>'
        + '<td class="views">' + Number(n.view_count || 0).toLocaleString() + '</td>'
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
  function showError()   { document.getElementById('page-error').style.display = 'flex'; }
  function hideError()   { document.getElementById('page-error').style.display = 'none'; }
  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  init();
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
