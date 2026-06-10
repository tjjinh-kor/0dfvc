<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'news');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/company.css">
<link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/company_news.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">회사소식</h2>

    <!-- 더미 데이터 알림 (API 미연결 시 표시) -->
    <div class="news-dev-notice" id="news-dev-notice">
      ⚠ 더미 데이터 표시 중 — API 연결 후 이 메시지는 사라집니다.
    </div>

    <!-- 로딩 스피너 -->
    <div class="news-spinner" id="spinner">
      <div class="spinner-ring"></div>
      <span>자료를 불러오는 중...</span>
    </div>

    <!-- 에러 -->
    <div class="news-error" id="news-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">자료를 불러오는 데 실패했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadNews()">다시 시도</button>
    </div>

    <!-- 본문 -->
    <div id="news-wrap" style="display:none">

      <!-- 툴바: 건수/페이지이동 + 검색 -->
      <div class="news-toolbar">
        <div class="news-toolbar-left">
          <span class="news-total-count" id="news-total-count"></span>
          <div class="news-page-nav">
            <span class="news-page-span" id="news-page-label"></span>
            <input type="number" class="news-page-input" id="page-input" min="1" value="1">
            <button class="news-page-go" onclick="goPageInput()">이동</button>
          </div>
        </div>
        <div class="news-toolbar-right">
          <div class="news-search">
            <select class="news-search-type" id="search-type">
              <option value="title">제목</option>
              <option value="writer">글쓴이</option>
            </select>
            <input type="text" class="news-search-input" id="search-input"
                   placeholder="검색어를 입력하세요" maxlength="100" autocomplete="off">
            <button class="news-search-btn" onclick="doSearch()">검색</button>
          </div>
        </div>
      </div>

      <!-- 테이블 -->
      <div class="news-table-wrap">
        <table class="tbl-news">
          <thead>
            <tr>
              <th class="col-num">순번</th>
              <th class="col-author">글쓴이</th>
              <th class="col-title">제목</th>
              <th class="col-date">등록일자</th>
              <th class="col-views">조회</th>
            </tr>
          </thead>
          <tbody id="news-tbody"></tbody>
        </table>
      </div>

      <!-- 페이지네이션 -->
      <div class="news-pagination" id="news-pagination"></div>
    </div>

  </div>
</div>

<script>
(function () {
  var API_BASE = '<?= API_URL ?>';
  var PER_PAGE = 15;
  var state    = { page: 1, q: '', type: 'title', total: 0 };

  var DUMMY = [
    {id:20, writer:'관리자', title:'대전청과(주), 지역 농가 물류·영농자재 지원 행사 성료', reg_date:'2026-05-07', views:116},
    {id:19, writer:'관리자', title:'대전청과, 친환경 농산물 유통 거점 역할 강화 추진', reg_date:'2026-04-28', views:258},
    {id:18, writer:'관리자', title:'대전청과, 해남 고구마 농가 영농자재 무상 지원', reg_date:'2026-04-28', views:140},
    {id:17, writer:'관리자', title:'대전청과 \'가격급락\' 작물 농가 경영 안정 지원 나서', reg_date:'2026-03-27', views:423},
    {id:16, writer:'이재학',  title:'대전청과 \'2026년 사과·배 초매식\'...\"올해도 함께 성장\"', reg_date:'2026-01-06', views:775},
    {id:15, writer:'관리자', title:'사령장 수여식 및 임원 인사 발령', reg_date:'2025-12-24', views:653},
    {id:14, writer:'관리자', title:'대전청과, 산지 농산물 품질 개선·소비촉진 지원 사업 시행', reg_date:'2025-11-27', views:644},
    {id:13, writer:'관리자', title:'2025년 공영도매시장 우수사례 경진대회 \'우수상\' 수상', reg_date:'2025-11-27', views:635},
    {id:12, writer:'관리자', title:'대전청과-세종시농업기술센터 MOU 체결... 유통 혁신 협업 강화', reg_date:'2025-07-17', views:1061},
    {id:11, writer:'관리자', title:'대전청과, 2025년 상반기 우수 경매사 시상식 개최', reg_date:'2025-06-10', views:489},
    {id:10, writer:'관리자', title:'대전청과 창립 30주년 기념행사 성황리 마무리', reg_date:'2025-05-15', views:872},
    {id: 9, writer:'관리자', title:'대전청과, 지역 취약계층 농산물 기부 봉사 활동', reg_date:'2025-04-03', views:312},
    {id: 8, writer:'이재학',  title:'대전청과, 스마트 경매 시스템 전면 도입 완료', reg_date:'2025-03-20', views:560},
    {id: 7, writer:'관리자', title:'2025년 설 연휴 경매 일정 및 영업 안내', reg_date:'2025-01-15', views:234},
    {id: 6, writer:'관리자', title:'대전청과, 2024년 하반기 경영 성과 보고 및 시상식', reg_date:'2024-12-27', views:398},
    {id: 5, writer:'관리자', title:'대전청과-충남농업기술원 업무협약 체결', reg_date:'2024-10-11', views:445},
    {id: 4, writer:'관리자', title:'대전청과, 전자송품장 시스템 고도화 완료', reg_date:'2024-08-22', views:302},
    {id: 3, writer:'관리자', title:'2024년 추석 연휴 경매 특별 운영 안내', reg_date:'2024-09-05', views:278},
    {id: 2, writer:'관리자', title:'대전청과, 지역 청년 농업인 육성 장학금 전달식', reg_date:'2024-05-30', views:521},
    {id: 1, writer:'관리자', title:'대전청과(주) 홈페이지 리뉴얼 오픈 안내', reg_date:'2023-11-01', views:1024},
  ];

  function init() {
    document.getElementById('search-input').addEventListener('keydown', function (e) {
      if (e.key === 'Enter') doSearch();
    });
    document.getElementById('page-input').addEventListener('keydown', function (e) {
      if (e.key === 'Enter') goPageInput();
    });
    loadNews();
  }

  window.doSearch = function () {
    state.q    = document.getElementById('search-input').value.trim();
    state.type = document.getElementById('search-type').value;
    state.page = 1;
    loadNews();
  };

  window.goPageInput = function () {
    var val  = parseInt(document.getElementById('page-input').value, 10);
    var total = Math.ceil(state.total / PER_PAGE) || 1;
    if (!val || val < 1) val = 1;
    if (val > total) val = total;
    goPage(val);
  };

  window.goPage = function (p) {
    var total = Math.ceil(state.total / PER_PAGE) || 1;
    if (p < 1 || p > total) return;
    state.page = p;
    loadNews();
    var el = document.querySelector('.sub-content');
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  window.loadNews = function () {
    showSpinner();
    hideError();
    document.getElementById('news-wrap').style.display = 'none';

    var url = API_BASE + '/api/company_news?page=' + state.page + '&per_page=' + PER_PAGE;
    if (state.q)    url += '&q='    + encodeURIComponent(state.q);
    if (state.type) url += '&type=' + encodeURIComponent(state.type);

    fetch(url)
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (res) {
        document.getElementById('news-dev-notice').style.display = 'none';
        state.total = (res.meta && res.meta.total) || 0;
        render(res.data || [], state.total);
      })
      .catch(function () {
        console.warn('[회사소식] API 연결 실패 — 더미 데이터로 표시 중');
        document.getElementById('news-dev-notice').style.display = 'flex';
        var field = state.type === 'writer' ? 'writer' : 'title';
        var filtered = DUMMY.filter(function (n) {
          return !state.q || n[field].indexOf(state.q) !== -1;
        });
        state.total = filtered.length;
        var s = (state.page - 1) * PER_PAGE;
        render(filtered.slice(s, s + PER_PAGE), state.total);
      });
  };

  function render(rows, total) {
    hideSpinner();
    var totalPages = Math.ceil(total / PER_PAGE) || 1;
    var offset     = total - (state.page - 1) * PER_PAGE;

    /* 툴바 갱신 */
    document.getElementById('news-total-count').innerHTML =
      '전체 <strong>' + total + '</strong>건';
    document.getElementById('news-page-label').textContent =
      '전체 ' + state.page + '/' + totalPages;
    document.getElementById('page-input').value = state.page;
    document.getElementById('page-input').max   = totalPages;

    /* 테이블 */
    var tbody = document.getElementById('news-tbody');
    if (!rows.length) {
      tbody.innerHTML = '<tr><td colspan="5" class="news-no-data">등록된 회사소식이 없습니다.</td></tr>';
      document.getElementById('news-pagination').innerHTML = '';
      document.getElementById('news-wrap').style.display = 'block';
      return;
    }

    var html = '';
    rows.forEach(function (n, i) {
      var viewUrl = '<?= BASE_PATH ?>/company/news-view.php?id=' + n.id
                  + (state.page > 1 ? '&page=' + state.page : '')
                  + (state.q ? '&q=' + encodeURIComponent(state.q) : '');
      html += '<tr onclick="location.href=\'' + viewUrl + '\'">'
        + '<td class="col-num">'   + (offset - i) + '</td>'
        + '<td class="col-author">' + esc(n.writer || '-') + '</td>'
        + '<td class="col-title"><a href="' + viewUrl + '">' + esc(n.title) + '</a></td>'
        + '<td class="col-date">'  + esc(n.reg_date) + '</td>'
        + '<td class="col-views">' + Number(n.views || 0).toLocaleString() + '</td>'
        + '</tr>';
    });
    tbody.innerHTML = html;

    renderPagination(total, totalPages);
    document.getElementById('news-wrap').style.display = 'block';
  }

  function renderPagination(total, totalPages) {
    var el   = document.getElementById('news-pagination');
    var html = '';
    var BLOCK = 10;
    var blockStart = Math.floor((state.page - 1) / BLOCK) * BLOCK + 1;
    var blockEnd   = Math.min(blockStart + BLOCK - 1, totalPages);

    html += btn('«', 1,             state.page === 1);
    html += btn('‹', state.page - 1, state.page === 1);
    if (blockStart > 1) html += '<span style="padding:0 4px;color:#bbb;line-height:34px">…</span>';
    for (var p = blockStart; p <= blockEnd; p++) {
      html += '<button class="news-pg-btn' + (p === state.page ? ' is-active' : '')
            + '" onclick="goPage(' + p + ')">' + p + '</button>';
    }
    if (blockEnd < totalPages) html += '<span style="padding:0 4px;color:#bbb;line-height:34px">…</span>';
    html += btn('›', state.page + 1, state.page === totalPages);
    html += btn('»', totalPages,     state.page === totalPages);
    el.innerHTML = html;
  }

  function btn(label, page, disabled) {
    return '<button class="news-pg-btn" onclick="goPage(' + page + ')"'
         + (disabled ? ' disabled' : '') + '>' + label + '</button>';
  }

  function showSpinner() {
    document.getElementById('spinner').style.display = 'flex';
  }
  function hideSpinner() {
    document.getElementById('spinner').style.display = 'none';
  }
  function hideError() {
    document.getElementById('news-error').style.display = 'none';
  }
  function esc(s) {
    return String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  init();
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
