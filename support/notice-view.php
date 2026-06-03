<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'notice');
$noticeId = max(0, (int)($_GET['id'] ?? 0));
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.notice-view-head {
  border-bottom: 2px solid var(--clr-primary);
  padding-bottom: 16px;
  margin-bottom: 24px;
}
.notice-view-title {
  font-size: 19px;
  font-weight: 700;
  color: var(--clr-text);
  line-height: 1.45;
  margin-bottom: 10px;
}
.notice-view-meta {
  display: flex;
  gap: 20px;
  font-size: 13px;
  color: var(--clr-text-sub);
}
.notice-view-body {
  min-height: 200px;
  line-height: 1.8;
  font-size: 14.5px;
  color: var(--clr-text);
  padding: 24px 0 32px;
  border-bottom: 1px solid var(--clr-border);
  white-space: pre-wrap;
  word-break: break-word;
}
.notice-nav {
  margin-top: 24px;
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  overflow: hidden;
}
.notice-nav-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 18px;
  font-size: 13.5px;
  border-bottom: 1px solid var(--clr-border);
  transition: background var(--ease);
}
.notice-nav-item:last-child { border-bottom: none; }
.notice-nav-item:hover { background: var(--clr-bg); }
.notice-nav-item a { color: var(--clr-text); text-decoration: none; flex: 1; }
.notice-nav-item a:hover { color: var(--clr-primary); }
.nav-label {
  width: 60px;
  font-size: 12px;
  font-weight: 700;
  color: var(--clr-text-sub);
  flex-shrink: 0;
}
.notice-nav-none { color: var(--clr-text-sub); font-style: italic; }
.notice-back {
  display: flex;
  justify-content: center;
  margin-top: 28px;
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">공지사항</h2>

    <div class="page-spinner" id="spinner">
      <div class="spinner-ring"></div>
      <span>공지사항을 불러오는 중...</span>
    </div>

    <div class="page-error" id="page-error">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">공지사항을 불러오는 데 실패했습니다.</p>
      <a href="/support/notice.php" class="btn btn-outline btn-sm">목록으로</a>
    </div>

    <div id="view-wrap" style="display:none">
      <div class="notice-view-head">
        <div class="notice-view-title" id="nv-title"></div>
        <div class="notice-view-meta">
          <span>등록일: <strong id="nv-date"></strong></span>
          <span>조회수: <strong id="nv-views"></strong></span>
        </div>
      </div>
      <div class="notice-view-body" id="nv-body"></div>

      <div class="notice-nav" id="notice-nav"></div>

      <div class="notice-back">
        <a href="/support/notice.php" class="btn btn-outline">목록으로</a>
      </div>
    </div>

  </div>
</div>

<script>
(function () {
  var API_BASE = '<?= API_URL ?>';
  var NOTICE_ID = <?= $noticeId ?>;

  var DUMMY_MAP = {
    15: {id:15, title:'2025년 설 연휴 영업 안내', date:'2025-01-10', views:312,
         body:'안녕하세요, 대전청과(주)입니다.\n\n2025년 설 연휴 기간 영업 일정을 안내드립니다.\n\n■ 휴무 기간: 2025년 1월 28일(화) ~ 1월 30일(목)\n■ 정상 영업 재개: 2025년 1월 31일(금)\n\n연휴 기간 중 긴급 문의사항은 대표전화(042-610-3400)로 연락 주시기 바랍니다.\n\n고객 여러분의 가정에 건강과 행복이 가득하시길 바랍니다.\n\n감사합니다.',
         prev:{id:14, title:'전자송품장 시스템 점검 안내 (1월 18일)'}, next:null},
    14: {id:14, title:'전자송품장 시스템 점검 안내 (1월 18일)', date:'2025-01-05', views:214,
         body:'안녕하세요, 대전청과(주)입니다.\n\n전자송품장 시스템 정기 점검이 예정되어 있어 안내드립니다.\n\n■ 점검 일시: 2025년 1월 18일(토) 02:00 ~ 06:00\n■ 점검 내용: 시스템 서버 업그레이드 및 보안 패치\n■ 영향: 점검 시간 중 전자송품장 서비스 이용 불가\n\n점검 중 불편을 드려 죄송합니다. 양해 부탁드립니다.\n\n감사합니다.',
         prev:{id:13, title:'2024년 연말 결산 경매 일정 안내'}, next:{id:15, title:'2025년 설 연휴 영업 안내'}},
    1:  {id:1, title:'대전청과(주) 홈페이지 오픈 안내', date:'2023-11-01', views:1024,
         body:'안녕하세요, 대전청과(주)입니다.\n\n새로운 홈페이지가 오픈되었습니다.\n\n더욱 편리하고 다양한 서비스를 제공하기 위해 홈페이지를 전면 개편하였습니다.\n주요 개선 내용은 다음과 같습니다.\n\n■ 실시간 시세 정보 제공\n■ 전자송품장 조회 기능\n■ 온라인도매시장 연계\n■ 모바일 최적화\n\n앞으로도 많은 이용 부탁드립니다. 감사합니다.',
         prev:null, next:{id:2, title:'시세현황 표기 방식 개선 안내'}},
  };

  function init() {
    if (!NOTICE_ID) { showError(); return; }
    loadNotice();
  }

  function loadNotice() {
    fetch(API_BASE + '/api/v1/support/notices/' + NOTICE_ID)
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (res) { renderNotice(res.data || res); })
      .catch(function () {
        var d = DUMMY_MAP[NOTICE_ID];
        if (d) {
          renderNotice(d);
        } else {
          var fallback = {
            id: NOTICE_ID, title:'공지사항 ' + NOTICE_ID, date:'2024-01-01', views:0,
            body:'내용을 불러올 수 없습니다.',
            prev: NOTICE_ID > 1  ? {id: NOTICE_ID - 1, title:'이전 공지사항'} : null,
            next: NOTICE_ID < 15 ? {id: NOTICE_ID + 1, title:'다음 공지사항'} : null,
          };
          renderNotice(fallback);
        }
      });
  }

  function renderNotice(n) {
    document.getElementById('spinner').style.display = 'none';
    document.getElementById('nv-title').textContent = n.title;
    document.getElementById('nv-date').textContent  = n.date;
    document.getElementById('nv-views').textContent = Number(n.views || 0).toLocaleString();
    document.getElementById('nv-body').textContent  = n.body || '';

    var prevHtml = n.prev
      ? '<a href="/support/notice-view.php?id=' + n.prev.id + '">' + esc(n.prev.title) + '</a>'
      : '<span class="notice-nav-none">이전 글이 없습니다.</span>';
    var nextHtml = n.next
      ? '<a href="/support/notice-view.php?id=' + n.next.id + '">' + esc(n.next.title) + '</a>'
      : '<span class="notice-nav-none">다음 글이 없습니다.</span>';

    document.getElementById('notice-nav').innerHTML =
      '<div class="notice-nav-item"><span class="nav-label">다음 글</span>' + nextHtml + '</div>' +
      '<div class="notice-nav-item"><span class="nav-label">이전 글</span>' + prevHtml + '</div>';

    document.getElementById('view-wrap').style.display = 'block';
  }

  function showError() {
    document.getElementById('spinner').style.display = 'none';
    document.getElementById('page-error').style.display = 'block';
  }

  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  init();
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
