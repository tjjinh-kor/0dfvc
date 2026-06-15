/**
 * snapscroll.js — 메인 페이지 섹션 단위 스크롤 (PC 전용)
 *
 * 적용 조건: body.is-home + 마우스 포인터(hover:hover, pointer:fine) + 너비 1024px 이상
 * 모바일·태블릿·트랙패드 과민 반응은 deltaAccum 임계값으로 처리
 */
(function () {
  'use strict';

  /* ── 1. PC 환경 체크 ──────────────────────────────────────
   *  (hover: hover) and (pointer: fine): 마우스 포인터 기기만
   *  window.innerWidth >= 1024: 태블릿 이하 제외
   *  body.is-home: 메인 페이지에서만 실행
   */
  if (!document.body.classList.contains('is-home')) return;
  if (window.innerWidth < 1024) return;
  if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

  /* ── 2. 상수 ──────────────────────────────────────────────
   *  LOCK_MS      : 한 번 스냅 후 다음 스냅까지 잠금 시간(ms)
   *                 smooth scroll 완료 예상 시간보다 길게 설정
   *  DELTA_THRESH : 휠 delta 누적 임계값 (픽셀 단위)
   *                 마우스 휠 1클릭 ≈ 100~120px → 80이면 즉시 반응
   *                 트랙패드는 여러 이벤트로 누적해야 도달 → 과민 방지
   */
  var LOCK_MS      = 900;
  var DELTA_THRESH = 80;

  /* ── 3. 상태 변수 ─────────────────────────────────────────*/
  var sections  = [];   // 스냅 대상 요소 배열
  var locked    = false; // 스크롤 잠금 플래그
  var deltaAccum = 0;    // 누적 휠 delta

  /* ── 4. 헬퍼 ─────────────────────────────────────────────*/

  /** 요소의 문서 기준 절대 Y 좌표 */
  function absTop(el) {
    return el.getBoundingClientRect().top + (window.scrollY || window.pageYOffset);
  }

  /** 고정 헤더 높이 */
  function headerH() {
    var h = document.getElementById('site-header');
    return h ? h.offsetHeight : 0;
  }

  /**
   * 섹션별 스크롤 목표 Y값
   *  - 히어로(index 0): 0 (헤더가 투명 오버레이 → 페이지 최상단)
   *  - 이후 섹션      : 섹션 상단 (고정 헤더가 섹션 위에 겹침,
   *                    각 섹션의 자체 padding-top으로 내용 노출)
   */
  function targetY(i) {
    if (i === 0) return 0;
    return Math.round(absTop(sections[i]));
  }

  /** 현재 스크롤 위치에서 가장 가까운 섹션 인덱스 */
  function currentIdx() {
    var sy = window.scrollY || window.pageYOffset;
    for (var i = sections.length - 1; i >= 0; i--) {
      if (sy >= targetY(i) - 80) return i;
    }
    return 0;
  }

  /* ── 5. 스냅 이동 ─────────────────────────────────────────*/
  function snapTo(i) {
    if (i < 0) i = 0;
    if (i >= sections.length) i = sections.length - 1;

    locked     = true;
    deltaAccum = 0;

    window.scrollTo({ top: targetY(i), behavior: 'smooth' });

    /* 잠금 해제 (smooth scroll 완료 후 여유 포함) */
    setTimeout(function () {
      locked     = false;
      deltaAccum = 0;
    }, LOCK_MS);
  }

  /* ── 6. 휠 이벤트 핸들러 ──────────────────────────────────*/
  function onWheel(e) {
    e.preventDefault(); // 브라우저 기본 스크롤 차단

    if (locked) return;

    var raw = e.deltaY || 0;

    /* deltaMode 정규화 (1=라인 단위, 2=페이지 단위 → 픽셀로 변환) */
    if (e.deltaMode === 1) raw *= 40;
    if (e.deltaMode === 2) raw *= 800;

    deltaAccum += raw;

    /* 임계값 미달 → 대기 (트랙패드 과민 방지) */
    if (Math.abs(deltaAccum) < DELTA_THRESH) return;

    var dir  = deltaAccum > 0 ? 1 : -1;
    var from = currentIdx();
    var to   = from + dir;

    deltaAccum = 0; // 즉시 초기화 (다음 제스처를 위해)

    if (to < 0 || to >= sections.length) return;

    snapTo(to);
  }

  /* ── 7. 키보드 핸들러 ──────────────────────────────────────*/
  function onKey(e) {
    if (locked) return;

    /* 입력 필드 안에서는 기본 동작 허용 */
    var tag = (e.target || document.activeElement).tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;

    var from = currentIdx();

    if (e.key === 'ArrowDown' || e.key === 'PageDown') {
      e.preventDefault();
      if (from < sections.length - 1) snapTo(from + 1);
    } else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
      e.preventDefault();
      if (from > 0) snapTo(from - 1);
    } else if (e.key === 'Home') {
      e.preventDefault();
      snapTo(0);
    } else if (e.key === 'End') {
      e.preventDefault();
      snapTo(sections.length - 1);
    }
  }

  /* ── 8. 초기화 ────────────────────────────────────────────*/
  function init() {
    /* 스냅 대상 섹션 수집 (null 필터) */
    sections = [
      document.querySelector('.home-hero'),
      document.querySelector('.home-middle'),
      document.querySelector('.home-social'),
      document.querySelector('.home-partners'),
      document.getElementById('site-footer'),
    ].filter(Boolean);

    if (sections.length < 2) return; // 섹션이 부족하면 비활성화

    /* 이벤트 등록
     *  wheel: passive:false 필수 (preventDefault 사용을 위해)
     */
    window.addEventListener('wheel', onWheel, { passive: false });
    document.addEventListener('keydown', onKey);

    /* 수동 스크롤(스크롤바 드래그 등) 후 상태 재동기화 */
    var syncTimer;
    window.addEventListener('scroll', function () {
      if (locked) return;
      clearTimeout(syncTimer);
      syncTimer = setTimeout(function () { /* idle — state synced via currentIdx() on next event */ }, 150);
    }, { passive: true });

    /* 창 크기 변경 시 스냅 비활성화 (모바일 회전 등) */
    window.addEventListener('resize', function () {
      if (window.innerWidth < 1024) {
        window.removeEventListener('wheel', onWheel, { passive: false });
        document.removeEventListener('keydown', onKey);
      }
    });
  }

  /* DOMContentLoaded 이후 초기화 (footer 등 뒤늦게 파싱되는 요소 포함) */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

}());
