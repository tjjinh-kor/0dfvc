<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'organization');

// get_db() — admin/_config.php 와 동일한 구현 (프론트 전용)
if (!function_exists('get_db')) {
    function get_db(): PDO {
        static $pdo = null;
        if ($pdo === null) {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return $pdo;
    }
}

// 담당자 조회 & 부서별 그룹핑
$deptMembers = [];
try {
    $stmt = get_db()->query(
        'SELECT dept, name, is_auctioneer, position, charge, email, photo
         FROM organization_members
         WHERE is_active = 1
         ORDER BY dept, sort_order, id'
    );
    foreach ($stmt->fetchAll() as $r) {
        $deptMembers[$r['dept']][] = $r;
    }
} catch (Throwable $e) { /* DB 미연결 시 무시 */ }

// 관리부 하위팀 데이터 존재 여부 (관리부 버튼 활성화 조건)
$hasSubDepts = !empty($deptMembers['총무부'])
            || !empty($deptMembers['경리부'])
            || !empty($deptMembers['전산실']);

require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/company.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">조직도</h2>

    <div class="org-tree">
      <div class="org-tree-node">

        <!-- ① 대표이사 -->
        <?php if (!empty($deptMembers['대표이사'])): ?>
          <button class="org-box org-box-ceo org-btn" type="button" data-dept="대표이사" data-panel="exec">
            대표이사 <span class="org-btn-arrow">▾</span>
          </button>
          <div class="org-member-panel org-exec-panel" id="org-exec-ceo">
            <div class="omp-inner" id="org-exec-ceo-inner"></div>
          </div>
        <?php else: ?>
          <div class="org-box org-box-ceo">대표이사</div>
        <?php endif; ?>
        <div class="org-vline" style="height:20px;"></div>

        <!-- ② 부사장 (단독 중앙) -->
        <?php if (!empty($deptMembers['부사장'])): ?>
          <button class="org-box org-box-dept org-btn" type="button" data-dept="부사장" data-panel="exec">
            부사장 <span class="org-btn-arrow">▾</span>
          </button>
          <div class="org-member-panel org-exec-panel" id="org-exec-vp">
            <div class="omp-inner" id="org-exec-vp-inner"></div>
          </div>
        <?php else: ?>
          <div class="org-box org-box-dept">부사장</div>
        <?php endif; ?>

        <div class="org-vline" style="height:20px;"></div>

        <!-- ③ 감사(과일부 열) + 이사(관리부 열) — 같은 행, 감사↔중앙 연결선 유지 -->
        <div style="display:flex; width:100%; position:relative; align-items:center; padding:16px 0;">

          <!-- 중앙 세로선 (부사장↔부서 연결) -->
          <div style="position:absolute; left:calc(50% - 1px); top:0; bottom:0; width:2px; background:#ccc;"></div>

          <!-- 감사→중앙 수평 연결선 -->
          <div style="position:absolute; left:calc(100%/6); right:50%; top:calc(50% - 1px); height:2px; background:#ccc;"></div>

          <!-- 과일부 열: 감사 -->
          <div style="flex:1; display:flex; justify-content:center; align-items:center; position:relative; z-index:1;">
            <?php if (!empty($deptMembers['감사'])): ?>
              <button class="org-box org-box-audit org-btn" type="button" style="min-width:110px;" data-dept="감사" data-panel="exec">
                감사 <span class="org-btn-arrow">▾</span>
              </button>
            <?php else: ?>
              <div class="org-box org-box-audit" style="min-width:110px;">감사</div>
            <?php endif; ?>
          </div>

          <!-- 채소부 열: 세로선 통과 -->
          <div style="flex:1;"></div>

          <!-- 관리부 열: 이사 -->
          <div style="flex:1; display:flex; justify-content:center; align-items:center; position:relative; z-index:1;">
            <?php if (!empty($deptMembers['이사'])): ?>
              <button class="org-box org-box-audit org-btn" type="button" style="min-width:110px;" data-dept="이사" data-panel="exec">
                이사 <span class="org-btn-arrow">▾</span>
              </button>
            <?php else: ?>
              <div class="org-box org-box-audit" style="min-width:110px;">이사</div>
            <?php endif; ?>
          </div>

        </div>

        <!-- 감사 / 이사 담당자 패널 (행 아래) -->
        <?php if (!empty($deptMembers['감사'])): ?>
        <div class="org-member-panel org-exec-panel" id="org-exec-auditor">
          <div class="omp-inner" id="org-exec-auditor-inner"></div>
        </div>
        <?php endif; ?>
        <?php if (!empty($deptMembers['이사'])): ?>
        <div class="org-member-panel org-exec-panel" id="org-exec-director">
          <div class="omp-inner" id="org-exec-director-inner"></div>
        </div>
        <?php endif; ?>

        <div class="org-vline" style="height:20px;"></div>

        <!-- ④ 하위 부서 3개 분기 -->
        <div class="org-branch org-cols-3">

          <!-- 과일부 -->
          <div class="org-branch-col">
            <?php if (!empty($deptMembers['과일부'])): ?>
              <button class="org-box org-box-dept org-btn" type="button"
                      data-dept="과일부" data-panel="main">
                과일부 <span class="org-btn-arrow">▾</span>
              </button>
            <?php else: ?>
              <div class="org-box org-box-dept">과일부</div>
            <?php endif; ?>
          </div>

          <!-- 채소부 -->
          <div class="org-branch-col">
            <?php if (!empty($deptMembers['채소부'])): ?>
              <button class="org-box org-box-dept org-btn" type="button"
                      data-dept="채소부" data-panel="main">
                채소부 <span class="org-btn-arrow">▾</span>
              </button>
            <?php else: ?>
              <div class="org-box org-box-dept">채소부</div>
            <?php endif; ?>
          </div>

          <!-- 관리부 + 하위팀 -->
          <div class="org-branch-col">
            <?php if ($hasSubDepts): ?>
              <button class="org-box org-box-dept org-btn" type="button"
                      data-dept="관리부" data-panel="main">
                관리부 <span class="org-btn-arrow">▾</span>
              </button>
            <?php else: ?>
              <div class="org-box org-box-dept">관리부</div>
            <?php endif; ?>
            <div class="org-vline" style="height:14px;"></div>
            <div class="org-teams">
              <?php foreach (['총무부', '경리부', '전산실'] as $sub): ?>
                <?php if (!empty($deptMembers[$sub])): ?>
                  <button class="org-box org-box-team org-btn" type="button"
                          data-dept="<?= $sub ?>" data-panel="sub">
                    <?= $sub ?> <span class="org-btn-arrow">▾</span>
                  </button>
                <?php else: ?>
                  <div class="org-box org-box-team"><?= $sub ?></div>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>

        </div>

      </div>
    </div><!-- /.org-tree -->

    <!-- 메인 패널: 과일부 / 채소부 / 관리부(합산) -->
    <div class="org-member-panel" id="org-panel">
      <div class="omp-inner" id="org-panel-inner"></div>
    </div>

    <!-- 서브 패널: 총무부 / 경리부 / 전산실 (개별) -->
    <div class="org-member-panel" id="org-sub-panel">
      <div class="omp-inner" id="org-sub-panel-inner"></div>
    </div>

    <p style="margin-top:28px; font-size:13px; color:var(--clr-text-sub); text-align:center;">
      ※ 조직 구성은 회사 내부 사정에 따라 변경될 수 있습니다.
    </p>

  </div>
</div>

<style>
/* ── 부서 버튼 ─────────────────────────────────────────── */
button.org-box { cursor:pointer; font-family:inherit; font-size:inherit; }
.org-btn { cursor:pointer; border:none; font-family:inherit; font-size:inherit; transition:opacity .15s; }

/* 총무부/경리부/전산실 버튼: company.css .org-box-team 과 동일하게 강제 적용 */
.org-teams button.org-box-team {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  text-align: center;
  background: var(--clr-white, #fff);
  color: var(--clr-primary, #1a5c2a);
  border: 1.5px solid var(--clr-primary, #1a5c2a);
  border-radius: 10px;
  padding: 7px 12px;
  font-size: 14px;
  font-weight: 500;
  line-height: 1.4;
  white-space: nowrap;
  min-width: 100px;
  box-shadow: 0 2px 8px rgba(26,92,42,.07);
}
.org-btn:hover { opacity:.82; }
.org-box-dept.org-btn.is-open  { box-shadow:0 0 0 3px rgba(255,255,255,.5), 0 4px 18px rgba(26,92,42,.35); }
.org-box-ceo.org-btn.is-open   { box-shadow:0 0 0 3px rgba(255,255,255,.6), 0 4px 18px rgba(26,92,42,.4); }
.org-box-team.org-btn.is-open  { box-shadow:0 0 0 3px rgba(26,92,42,.25), 0 4px 12px rgba(26,92,42,.18); }
.org-box-audit.org-btn.is-open { box-shadow:0 0 0 3px rgba(26,92,42,.2),  0 4px 14px rgba(26,92,42,.22); }
.org-btn-arrow { display:inline-block; font-size:10px; margin-left:4px; transition:transform .22s; }
.org-btn.is-open .org-btn-arrow { transform:rotate(180deg); }

/* ── 슬라이드다운 패널 ─────────────────────────────────── */
.org-member-panel { overflow:hidden; max-height:0; transition:max-height .42s ease; }
.org-member-panel.is-open { max-height:1200px; }
/* org-tree-node 는 align-items:center 이므로 exec 패널이 박스 너비로 수축하는 것 방지 */
.org-exec-panel { width:100%; }

.omp-inner { padding:20px 0 10px; }

.omp-title {
  font-size:14px; font-weight:700; color:var(--clr-primary);
  padding-bottom:10px;
  border-bottom:1px solid var(--clr-primary-lt, #e8f4eb);
  margin-bottom:16px;
}

/* 관리부 그룹 */
.omp-group { padding:6px 0 18px; border-bottom:1px dashed #d8e8db; }
.omp-group:last-child { border-bottom:none; padding-bottom:0; }
.omp-subtitle { font-size:13px; font-weight:700; color:var(--clr-text-sub,#555); margin-bottom:10px; }

/* ── 슬라이더 레이아웃 ─────────────────────────────────── */
.omp-swrap { width:100%; transition: opacity .18s ease; }
.omp-inner.is-loading .omp-swrap { opacity: 0; }
.omp-nav   { display:flex; align-items:center; gap:6px; }
.omp-viewport { overflow:hidden; flex:1; min-width:0; }
.omp-track {
  display:flex;
  gap:20px; /* SL_GAP 과 반드시 일치 */
  transition:transform .3s ease;
  will-change:transform;
}
/* 카드 너비: JS가 --sl-card-w 변수 설정 */
.omp-swrap .omc {
  flex: 0 0 var(--sl-card-w, 200px);
  min-width: 0;
  box-sizing: border-box;
}

/* 화살표 버튼 */
.omp-arrow {
  flex-shrink:0;
  width:34px; height:34px; border-radius:50%;
  border:1px solid #d0ddd3; background:#fff;
  cursor:pointer; font-size:20px; line-height:1;
  color:var(--clr-primary, #1a5c2a);
  display:flex; align-items:center; justify-content:center;
  transition:background .15s, box-shadow .15s;
  user-select:none;
}
.omp-arrow:hover:not(:disabled) { background:var(--clr-primary-lt,#e8f4eb); box-shadow:0 2px 8px rgba(26,92,42,.12); }
.omp-arrow:disabled { opacity:.25; cursor:default; }

/* 도트 인디케이터 */
.omp-dots { display:flex; justify-content:center; gap:7px; padding:10px 0 2px; }
.omp-dot {
  width:7px; height:7px; border-radius:50%;
  background:#c8d8ca; cursor:pointer;
  border:none; padding:0; flex-shrink:0;
  transition:background .2s, transform .2s;
}
.omp-dot.is-active { background:var(--clr-primary,#1a5c2a); transform:scale(1.3); }

/* ── 담당자 카드 ────────────────────────────────────────── */
.omc {
  display:flex; flex-direction:row; align-items:stretch; gap:0;
  background:#fff; border:1px solid #ddeee1; border-radius:18px;
  padding:0; box-sizing:border-box; overflow:hidden; min-height:150px;
  box-shadow:0 4px 20px rgba(0,0,0,.07);
  transition:transform .18s, box-shadow .18s;
}
.omc:hover { transform:translateY(-5px); box-shadow:0 10px 32px rgba(26,92,42,.16); }
.omc-avatar {
  width:120px; max-width:120px; min-height:150px; border-radius:8px 0 0 8px;
  background:var(--clr-primary,#1a5c2a); color:#fff;
  font-size:36px; font-weight:700;
  display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.omc-photo       { width:120px; max-width:120px; height:100%; min-height:150px; border-radius:8px 0 0 8px; object-fit:cover; flex-shrink:0; border:none; }
.omc-info        { display:flex; flex-direction:column; gap:4px; flex:1; min-width:0; overflow:hidden; padding:14px 16px; justify-content:center; }
.omc-name        { font-size:17px; font-weight:800; color:var(--clr-text,#1a1a1a); text-align:left; display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
.omc-badge       { font-size:10px; font-weight:700; color:#fff; background:var(--clr-primary,#1a5c2a); border-radius:4px; padding:2px 6px; white-space:nowrap; flex-shrink:0; }
.omc-position    { font-size:13px; font-weight:600; color:var(--clr-text-sub,#555); text-align:left; }
.omc-charge-wrap { display:flex; flex-wrap:wrap; gap:5px; justify-content:flex-start; margin-top:2px; max-width:100%; overflow:hidden; }
.omc-tag         { font-size:11px; font-weight:600; color:var(--clr-primary,#1a5c2a); background:var(--clr-primary-lt,#e8f4eb); border-radius:20px; padding:3px 10px; white-space:nowrap; }
.omc-email       { font-size:12px; color:var(--clr-text-sub,#555); margin-top:2px; text-align:left; word-break:break-all; }
</style>

<script>
var DEPT_DATA   = <?= json_encode($deptMembers, JSON_UNESCAPED_UNICODE) ?>;
var UPLOAD_BASE = '<?= BASE_PATH ?>/uploads/org/';
var SUB_DEPTS   = ['총무부', '경리부', '전산실'];
var SL_GAP      = 20; // 카드 사이 간격(px)

var openMain = null;
var openSub  = null;
var sliders  = {};   // sid → { idx, perPage, pageCount, cardW, track, dotsEl, prevBtn, nextBtn }
var mainOpenTimer = null; // 부서 전환 시 close→open 타이머

var EXEC_DEPTS = ['대표이사', '부사장', '감사', '이사'];
var EXEC_IDS   = {
  '대표이사': { panel: 'org-exec-ceo',      inner: 'org-exec-ceo-inner' },
  '부사장':   { panel: 'org-exec-vp',       inner: 'org-exec-vp-inner' },
  '감사':     { panel: 'org-exec-auditor',  inner: 'org-exec-auditor-inner' },
  '이사':     { panel: 'org-exec-director', inner: 'org-exec-director-inner' },
};
var openExecs = {};

/* ══════════════════════════════════════════════
   패널 열기/닫기
══════════════════════════════════════════════ */
document.querySelectorAll('.org-btn').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var dept = this.dataset.dept;
    if      (this.dataset.panel === 'exec') handleExecClick(dept, this);
    else if (this.dataset.panel === 'sub')  handleSubClick(dept, this);
    else                                    handleMainClick(dept, this);
  });
});

function handleMainClick(dept, btn) {
  closeSubPanel();
  closeAllExecPanels();
  if (openMain === dept) { closeMainPanel(); return; }

  var panel   = document.getElementById('org-panel');
  var inner   = document.getElementById('org-panel-inner');
  var wasOpen = openMain !== null;

  if (openMain) clearBtnState(openMain);
  openMain = null;
  if (mainOpenTimer) { clearTimeout(mainOpenTimer); mainOpenTimer = null; }

  function doOpen() {
    inner.innerHTML = dept === '관리부' ? renderMgmtPanel() : renderSinglePanel(dept);
    inner.classList.add('is-loading');
    panel.classList.add('is-open');
    btn.classList.add('is-open');
    openMain = dept;
    mainOpenTimer = setTimeout(function() { initSliders(inner); mainOpenTimer = null; }, 450);
    panelScrollIntoView(panel);
  }

  if (wasOpen) {
    // 이미 열린 패널: 닫힘 전환(0.42s) 후 새 부서로 교체
    panel.classList.remove('is-open');
    mainOpenTimer = setTimeout(doOpen, 430);
  } else {
    doOpen();
  }
}

function handleSubClick(dept, btn) {
  closeMainPanel();
  closeAllExecPanels();
  if (openSub === dept) { closeSubPanel(); return; }
  if (openSub) clearBtnState(openSub);

  var panel = document.getElementById('org-sub-panel');
  var inner = document.getElementById('org-sub-panel-inner');
  inner.innerHTML = renderSinglePanel(dept);
  inner.classList.add('is-loading');
  panel.classList.add('is-open');
  btn.classList.add('is-open');
  openSub = dept;
  setTimeout(function() { initSliders(inner); }, 450);
  panelScrollIntoView(panel);
}

function closeMainPanel() {
  document.getElementById('org-panel').classList.remove('is-open');
  if (openMain) clearBtnState(openMain);
  openMain = null;
}
function closeSubPanel() {
  document.getElementById('org-sub-panel').classList.remove('is-open');
  if (openSub) clearBtnState(openSub);
  openSub = null;
}
function handleExecClick(dept, btn) {
  closeMainPanel();
  closeSubPanel();
  var map = EXEC_IDS[dept];
  if (!map) return;
  var panel = document.getElementById(map.panel);
  var inner = document.getElementById(map.inner);
  if (!panel || !inner) return;
  if (openExecs[dept]) {
    panel.classList.remove('is-open');
    btn.classList.remove('is-open');
    openExecs[dept] = false;
  } else {
    inner.innerHTML = renderSinglePanel(dept);
    inner.classList.add('is-loading');
    panel.classList.add('is-open');
    btn.classList.add('is-open');
    openExecs[dept] = true;
    setTimeout(function() { initSliders(inner); }, 450);
    panelScrollIntoView(panel);
  }
}

function closeAllExecPanels() {
  EXEC_DEPTS.forEach(function(dept) {
    var map = EXEC_IDS[dept];
    if (!map) return;
    var panel = document.getElementById(map.panel);
    if (panel) panel.classList.remove('is-open');
    clearBtnState(dept);
    openExecs[dept] = false;
  });
}

function clearBtnState(dept) {
  var b = document.querySelector('.org-btn[data-dept="' + dept + '"]');
  if (b) b.classList.remove('is-open');
}
function panelScrollIntoView(panel) {
  setTimeout(function() { panel.scrollIntoView({ behavior:'smooth', block:'nearest' }); }, 60);
}

/* ══════════════════════════════════════════════
   HTML 렌더
══════════════════════════════════════════════ */
function renderSinglePanel(dept) {
  var members = DEPT_DATA[dept] || [];
  var title = EXEC_DEPTS.indexOf(dept) === -1
    ? '<div class="omp-title">' + esc(dept) + '</div>'
    : '';
  return title + renderSliderHtml(dept, members);
}

function renderMgmtPanel() {
  var html = '<div class="omp-title">관리부</div>';
  SUB_DEPTS.forEach(function(dept) {
    var members = DEPT_DATA[dept];
    if (!members || !members.length) return;
    html += '<div class="omp-group">'
          + '<div class="omp-subtitle">' + esc(dept) + '</div>'
          + renderSliderHtml(dept, members)
          + '</div>';
  });
  return html;
}

function renderSliderHtml(sid, members) {
  var cards = members.map(renderCard).join('');
  return '<div class="omp-swrap" data-sid="' + esc(sid) + '">'
    + '<div class="omp-nav">'
    +   '<button class="omp-arrow omp-arrow-prev" type="button" aria-label="이전">&#8249;</button>'
    +   '<div class="omp-viewport"><div class="omp-track">' + cards + '</div></div>'
    +   '<button class="omp-arrow omp-arrow-next" type="button" aria-label="다음">&#8250;</button>'
    + '</div>'
    + '<div class="omp-dots"></div>'
    + '</div>';
}

function renderCard(m) {
  var name = m.name || '';
  var pic = m.photo
    ? '<img class="omc-photo" src="' + UPLOAD_BASE + esc(m.photo) + '" alt="' + esc(name) + '">'
    : '<div class="omc-avatar">' + esc(name.charAt(0) || '?') + '</div>';
  var badge    = m.is_auctioneer == 1 ? '<span class="omc-badge">경매사</span>' : '';
  var position = m.position ? '<div class="omc-position">' + esc(m.position) + '</div>' : '';
  var charge   = '';
  if (m.charge) {
    var tags = m.charge.split(/[,·\/]+/).map(function(t){ return t.trim(); }).filter(Boolean);
    charge = '<div class="omc-charge-wrap">'
      + tags.map(function(t){ return '<span class="omc-tag">' + esc(t) + '</span>'; }).join('')
      + '</div>';
  }
  var email = m.email ? '<div class="omc-email">' + esc(m.email) + '</div>' : '';
  return '<div class="omc">'
    + pic
    + '<div class="omc-info">'
    +   '<div class="omc-name">' + esc(name) + badge + '</div>'
    +   position
    +   charge
    +   email
    + '</div>'
    + '</div>';
}

/* ══════════════════════════════════════════════
   슬라이더 엔진
══════════════════════════════════════════════ */
function getPerPage() {
  var w = window.innerWidth;
  return w >= 480 ? 2 : 1;
}

function initSliders(container) {
  container.querySelectorAll('.omp-swrap').forEach(function(wrap) {
    var sid      = wrap.dataset.sid;
    var perPage  = getPerPage();
    var track    = wrap.querySelector('.omp-track');
    var viewport = wrap.querySelector('.omp-viewport');
    var dotsEl   = wrap.querySelector('.omp-dots');
    var prevBtn  = wrap.querySelector('.omp-arrow-prev');
    var nextBtn  = wrap.querySelector('.omp-arrow-next');
    var total    = track.querySelectorAll('.omc').length;
    var pageCount = Math.max(1, Math.ceil(total / perPage));

    // 카드 너비 계산 (getBoundingClientRect은 width를 정확히 반환)
    var vpW   = viewport.getBoundingClientRect().width || viewport.offsetWidth;
    var cardW = Math.floor((vpW - (perPage - 1) * SL_GAP) / perPage);
    wrap.style.setProperty('--sl-card-w', cardW + 'px');

    sliders[sid] = { idx:0, perPage:perPage, pageCount:pageCount,
                     cardW:cardW, track:track, dotsEl:dotsEl,
                     prevBtn:prevBtn, nextBtn:nextBtn };

    if (pageCount <= 1) {
      // 한 페이지 이하: 화살표 제거 → 뷰포트 너비 재계산 → 카드 중앙 정렬
      if (prevBtn) prevBtn.style.display = 'none';
      if (nextBtn) nextBtn.style.display = 'none';
      if (dotsEl)  dotsEl.style.display  = 'none';
      var vpW2  = viewport.getBoundingClientRect().width || viewport.offsetWidth;
      cardW     = Math.floor((vpW2 - (perPage - 1) * SL_GAP) / perPage);
      wrap.style.setProperty('--sl-card-w', cardW + 'px');
      sliders[sid].cardW = cardW;
      track.style.justifyContent = 'center';
    } else {
      buildDots(sid);
      syncControls(sid);
      if (prevBtn) prevBtn.onclick = function(e) { e.stopPropagation(); navSlider(sid, -1); };
      if (nextBtn) nextBtn.onclick = function(e) { e.stopPropagation(); navSlider(sid,  1); };
      attachTouch(wrap, sid);
    }
  });
  // --sl-card-w 설정 완료 후 다음 프레임에서 is-loading 해제 → 카드가 올바른 너비로 첫 등장
  requestAnimationFrame(function() {
    container.classList.remove('is-loading');
  });
}

function navSlider(sid, dir) {
  var s = sliders[sid];
  if (!s) return;
  var next = s.idx + dir;
  if (next < 0 || next >= s.pageCount) return;
  s.idx = next;
  applyTransform(sid);
  syncControls(sid);
}

function applyTransform(sid) {
  var s = sliders[sid];
  if (!s) return;
  var total  = s.track.querySelectorAll('.omc').length;
  var trackW = total * s.cardW + (total - 1) * SL_GAP;
  var vpW    = s.track.parentElement.offsetWidth;
  var maxOff = Math.max(0, trackW - vpW);
  var rawOff = s.idx * s.perPage * (s.cardW + SL_GAP);
  s.track.style.transform = 'translateX(-' + Math.min(rawOff, maxOff) + 'px)';
}

function buildDots(sid) {
  var s = sliders[sid];
  if (!s || !s.dotsEl) return;
  var html = '';
  for (var i = 0; i < s.pageCount; i++) {
    html += '<button class="omp-dot' + (i === 0 ? ' is-active' : '')
          + '" type="button" data-sid="' + esc(sid) + '" data-idx="' + i + '"></button>';
  }
  s.dotsEl.innerHTML = html;
  s.dotsEl.querySelectorAll('.omp-dot').forEach(function(dot) {
    dot.onclick = function(e) {
      e.stopPropagation();
      var ds = sliders[this.dataset.sid];
      if (!ds) return;
      ds.idx = parseInt(this.dataset.idx, 10);
      applyTransform(this.dataset.sid);
      syncControls(this.dataset.sid);
    };
  });
}

function syncControls(sid) {
  var s = sliders[sid];
  if (!s) return;
  if (s.prevBtn) s.prevBtn.disabled = (s.idx === 0);
  if (s.nextBtn) s.nextBtn.disabled = (s.idx >= s.pageCount - 1);
  if (s.dotsEl) {
    s.dotsEl.querySelectorAll('.omp-dot').forEach(function(dot, i) {
      dot.classList.toggle('is-active', i === s.idx);
    });
  }
}

/* ── 터치 스와이프 ─────────────────────────────────── */
function attachTouch(wrap, sid) {
  var startX = 0, startY = 0, dragging = false;
  wrap.addEventListener('touchstart', function(e) {
    startX   = e.touches[0].clientX;
    startY   = e.touches[0].clientY;
    dragging = false;
  }, { passive: true });
  wrap.addEventListener('touchmove', function(e) {
    var dx = e.touches[0].clientX - startX;
    var dy = e.touches[0].clientY - startY;
    if (!dragging && Math.abs(dx) > Math.abs(dy)) {
      dragging = true;
    }
    if (dragging) e.preventDefault();
  }, { passive: false });
  wrap.addEventListener('touchend', function(e) {
    if (!dragging) return;
    var dx = e.changedTouches[0].clientX - startX;
    if (Math.abs(dx) > 40) navSlider(sid, dx < 0 ? 1 : -1);
    dragging = false;
  }, { passive: true });
}

function esc(s) {
  return String(s)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
