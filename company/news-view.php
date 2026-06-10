<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu    = getCurrentMenu('company', 'news');
$newsId  = max(0, (int)($_GET['id']   ?? 0));
$backPage = max(1, (int)($_GET['page'] ?? 1));
$backQ    = trim($_GET['q'] ?? '');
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
      <a href="<?= BASE_PATH ?>/company/news.php" class="btn btn-outline btn-sm">목록으로</a>
    </div>

    <!-- 본문 -->
    <div id="view-wrap" style="display:none">

      <!-- 헤더 박스 -->
      <div class="nv-head">
        <div class="nv-title" id="nv-title"></div>
        <div class="nv-meta">
          <span>작성일: <strong id="nv-date"></strong></span>
          <span>조회수: <strong id="nv-views"></strong></span>
        </div>
      </div>
      <hr class="nv-divider">

      <!-- 출처 / 원문보기 (source가 있을 때만 표시) -->
      <div class="nv-source" id="nv-source" style="display:none">
        <div class="nv-source-row" id="nv-source-row">
          <span class="nv-source-label">출처</span>
          <span class="nv-source-val" id="nv-source-val"></span>
        </div>
        <div class="nv-source-row" id="nv-url-row">
          <span class="nv-source-label">원문보기</span>
          <span class="nv-source-val" id="nv-url-val"></span>
        </div>
      </div>

      <!-- 본문 -->
      <div class="nv-body" id="nv-body"></div>

      <!-- 이전/다음 -->
      <div class="news-nav" id="news-nav"></div>

      <!-- 목록 버튼 -->
      <div class="news-back">
        <a href="<?= BASE_PATH ?>/company/news.php<?= $backPage > 1 ? '?page='.$backPage : '' ?><?= $backQ ? ($backPage > 1 ? '&' : '?').'q='.htmlspecialchars($backQ) : '' ?>"
           class="btn btn-outline">목록으로</a>
      </div>

    </div>

  </div>
</div>

<script>
(function () {
  var API_BASE = '<?= API_URL ?>';
  var NEWS_ID  = <?= $newsId ?>;

  /* 더미 데이터 (API 연결 전 폴백) */
  var DUMMY_MAP = {
    20: {
      id: 20, writer: '관리자',
      title: '대전청과(주), 지역 농가 물류·영농자재 지원 행사 성료',
      reg_date: '2026-05-07', views: 117,
      source: '농민신문', url: '',
      content: '<p>대전청과(주)(대표이사 송인석)는 지난 6일 대전광역시 오정농수산물도매시장 내 본사 앞마당에서 지역 농가를 대상으로 물류 지원 및 영농자재 무상 전달 행사를 성황리에 마무리했습니다.</p>'
             + '<p>이날 행사에는 대전·충남 지역 농가 대표 50여 명이 참석해 영농자재 키트와 운송 비용 지원 바우처를 전달받았습니다.</p>'
             + '<p>송인석 대표이사는 "산지 부담을 줄이고 안정적인 출하 환경을 조성하는 것이 도매법인의 사명"이라며 "앞으로도 생산자와 소비자 모두가 만족할 수 있는 유통 구조를 만들어 나가겠다"고 밝혔습니다.</p>',
      prev: {id: 19, title: '대전청과, 친환경 농산물 유통 거점 역할 강화 추진'},
      next: null
    },
    19: {
      id: 19, writer: '관리자',
      title: '대전청과, 친환경 농산물 유통 거점 역할 강화 추진',
      reg_date: '2026-04-28', views: 259,
      source: '농수산물유통뉴스', url: '',
      content: '<p>대전청과(주)가 친환경 농산물의 안정적인 유통 확대를 위해 물류 인프라 투자를 강화한다고 28일 밝혔습니다.</p>'
             + '<p>회사는 올해 상반기 중 친환경 농산물 전용 경매 라인을 별도로 운영하고, 냉장 보관 시설을 확충할 계획입니다.</p>'
             + '<p>대전청과 관계자는 "소비자들의 친환경 식품에 대한 관심이 높아지는 만큼 산지에서 소비자 식탁까지 신뢰할 수 있는 유통 체계를 갖추겠다"고 말했습니다.</p>',
      prev: {id: 18, title: '대전청과, 해남 고구마 농가 영농자재 무상 지원'},
      next: {id: 20, title: '대전청과(주), 지역 농가 물류·영농자재 지원 행사 성료'}
    },
    1: {
      id: 1, writer: '관리자',
      title: '대전청과(주) 홈페이지 리뉴얼 오픈 안내',
      reg_date: '2023-11-01', views: 1025,
      source: '', url: '',
      content: '<p>안녕하세요, 대전청과(주)입니다.</p>'
             + '<p>새로운 홈페이지가 오픈되었습니다. 더욱 편리하고 다양한 서비스를 제공하기 위해 홈페이지를 전면 개편하였습니다.</p>'
             + '<p>주요 개선 내용은 다음과 같습니다.</p>'
             + '<ul style="padding-left:20px;line-height:2">'
             + '<li>실시간 시세 정보 제공</li>'
             + '<li>전자송품장 조회 기능</li>'
             + '<li>온라인도매시장 연계</li>'
             + '<li>모바일 최적화</li>'
             + '</ul>'
             + '<p>앞으로도 많은 이용 부탁드립니다. 감사합니다.</p>',
      prev: null,
      next: {id: 2, title: '대전청과, 지역 청년 농업인 육성 장학금 전달식'}
    }
  };

  function init() {
    if (!NEWS_ID) { showError(); return; }
    loadArticle();
  }

  function loadArticle() {
    fetch(API_BASE + '/api/company_news/' + NEWS_ID)
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (res) {
        document.getElementById('news-dev-notice').style.display = 'none';
        render(res.data || res);
      })
      .catch(function () {
        console.warn('[회사소식] API 연결 실패 — 더미 데이터로 표시 중');
        document.getElementById('news-dev-notice').style.display = 'flex';
        var d = DUMMY_MAP[NEWS_ID];
        if (!d) {
          /* 더미맵에 없는 ID는 기본 구조로 생성 */
          d = {
            id: NEWS_ID, writer: '관리자',
            title: '회사소식 ' + NEWS_ID,
            reg_date: '2024-01-01', views: 0,
            source: '', url: '',
            content: '<p>내용을 불러올 수 없습니다.</p>',
            prev: NEWS_ID > 1  ? {id: NEWS_ID - 1, title: '이전 소식'} : null,
            next: NEWS_ID < 20 ? {id: NEWS_ID + 1, title: '다음 소식'} : null
          };
        }
        render(d);
      });
  }

  function render(n) {
    /* 헤더 */
    document.getElementById('nv-title').textContent = n.title    || '';
    document.getElementById('nv-date').textContent  = n.reg_date || '';
    document.getElementById('nv-views').textContent = Number(n.views || 0).toLocaleString();

    /* 출처/원문 */
    var srcBox   = document.getElementById('nv-source');
    var srcRow   = document.getElementById('nv-source-row');
    var urlRow   = document.getElementById('nv-url-row');
    var hasSrc   = n.source && n.source.trim();
    var hasUrl   = n.url    && n.url.trim();
    if (hasSrc || hasUrl) {
      srcBox.style.display = 'block';
      if (hasSrc) {
        document.getElementById('nv-source-val').textContent = n.source;
      } else {
        srcRow.style.display = 'none';
      }
      if (hasUrl) {
        document.getElementById('nv-url-val').innerHTML =
          '<a href="' + esc(n.url) + '" target="_blank" rel="noopener noreferrer">' + esc(n.url) + '</a>';
      } else {
        urlRow.style.display = 'none';
      }
    }

    /* 본문 */
    var bodyEl = document.getElementById('nv-body');
    if (n.content && /<[a-z][\s\S]*>/i.test(n.content)) {
      bodyEl.innerHTML = n.content;
    } else {
      bodyEl.textContent = n.content || '';
      bodyEl.style.whiteSpace = 'pre-wrap';
    }

    /* 이전/다음 */
    var backBase = '<?= BASE_PATH ?>/company/news-view.php';
    var prevHtml = n.prev
      ? '<a href="' + backBase + '?id=' + n.prev.id + '">' + esc(n.prev.title) + '</a>'
      : '<span class="news-nav-none">이전 글이 없습니다.</span>';
    var nextHtml = n.next
      ? '<a href="' + backBase + '?id=' + n.next.id + '">' + esc(n.next.title) + '</a>'
      : '<span class="news-nav-none">다음 글이 없습니다.</span>';
    document.getElementById('news-nav').innerHTML =
      '<div class="news-nav-item"><span class="news-nav-label">다음 글</span>' + nextHtml + '</div>' +
      '<div class="news-nav-item"><span class="news-nav-label">이전 글</span>' + prevHtml + '</div>';

    document.getElementById('spinner').style.display   = 'none';
    document.getElementById('view-wrap').style.display = 'block';
  }

  function showError() {
    document.getElementById('spinner').style.display    = 'none';
    document.getElementById('news-error').style.display = 'block';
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
