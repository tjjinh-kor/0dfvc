'use strict';

/**
 * 이미지 라이트박스 (Vanilla JS)
 *
 * 사용법:
 *   <div class="gallery-item"
 *        data-title="제목"
 *        data-date="2024.06.01"
 *        data-caption="설명"
 *        data-color="#e8f4eb">
 *     ...
 *   </div>
 */
(function () {
  /* ── CSS 주입 ──────────────────────────────── */
  var css = [
    '#js-lb{position:fixed;inset:0;z-index:9000;display:flex;align-items:center;justify-content:center;gap:20px;padding:20px;box-sizing:border-box}',
    '#js-lb[hidden]{display:none!important}',
    '.lb-bg{position:absolute;inset:0;background:rgba(0,0,0,.88);cursor:pointer}',
    '.lb-nav{position:relative;z-index:1;flex-shrink:0;width:46px;height:46px;background:rgba(255,255,255,.14);border:2px solid rgba(255,255,255,.32);color:#fff;border-radius:50%;font-size:20px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s;font-family:inherit}',
    '.lb-nav:hover{background:rgba(255,255,255,.28)}',
    '.lb-box{position:relative;z-index:1;width:min(640px,100%);background:#fff;border-radius:6px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.5);max-height:calc(100vh - 48px);overflow-y:auto}',
    '.lb-close{position:absolute;top:10px;right:10px;z-index:2;width:32px;height:32px;background:rgba(0,0,0,.5);color:#fff;border:none;border-radius:50%;font-size:17px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s}',
    '.lb-close:hover{background:rgba(0,0,0,.82)}',
    '.lb-media{aspect-ratio:16/9;overflow:hidden}',
    '.lb-ph{width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;font-size:13px;color:#aaa}',
    '.lb-ph img{max-width:100%;max-height:100%;object-fit:contain;display:block}',
    '.lb-info{padding:16px 22px 8px}',
    '.lb-title{display:block;font-size:16px;font-weight:700;color:#222;margin-bottom:4px}',
    '.lb-date{display:block;font-size:12px;color:#999;margin-bottom:8px}',
    '.lb-caption{margin:0;font-size:13.5px;color:#555;line-height:1.75}',
    '.lb-counter{padding:8px 22px 16px;text-align:right;font-size:12px;color:#bbb}',
    '@media(max-width:600px){#js-lb{gap:0;padding:10px}.lb-nav{display:none}.lb-box{max-height:calc(100vh - 24px)}}'
  ].join('');

  var styleEl = document.createElement('style');
  styleEl.textContent = css;
  document.head.appendChild(styleEl);

  /* ── 상태 ──────────────────────────────────── */
  var items = [];
  var cur   = 0;
  var wrap, mediaEl, titleEl, dateEl, captionEl, counterEl;

  /* ── DOM 구성 ───────────────────────────────── */
  function buildDOM() {
    wrap = document.createElement('div');
    wrap.id = 'js-lb';
    wrap.hidden = true;
    wrap.setAttribute('role', 'dialog');
    wrap.setAttribute('aria-modal', 'true');
    wrap.setAttribute('aria-label', '이미지 확대보기');
    wrap.innerHTML = [
      '<div class="lb-bg"></div>',
      '<button class="lb-nav lb-prev" aria-label="이전">&#10094;</button>',
      '<div class="lb-box">',
        '<button class="lb-close" aria-label="닫기">&#x2715;</button>',
        '<div class="lb-media"></div>',
        '<div class="lb-info">',
          '<strong class="lb-title"></strong>',
          '<time class="lb-date"></time>',
          '<p class="lb-caption"></p>',
        '</div>',
        '<div class="lb-counter"></div>',
      '</div>',
      '<button class="lb-nav lb-next" aria-label="다음">&#10095;</button>'
    ].join('');
    document.body.appendChild(wrap);

    mediaEl   = wrap.querySelector('.lb-media');
    titleEl   = wrap.querySelector('.lb-title');
    dateEl    = wrap.querySelector('.lb-date');
    captionEl = wrap.querySelector('.lb-caption');
    counterEl = wrap.querySelector('.lb-counter');

    wrap.querySelector('.lb-bg').addEventListener('click', close);
    wrap.querySelector('.lb-close').addEventListener('click', close);
    wrap.querySelector('.lb-prev').addEventListener('click', function () { move(-1); });
    wrap.querySelector('.lb-next').addEventListener('click', function () { move(1); });

    document.addEventListener('keydown', function (e) {
      if (wrap.hidden) return;
      if (e.key === 'Escape' || e.key === 'Esc') close();
      if (e.key === 'ArrowLeft')  move(-1);
      if (e.key === 'ArrowRight') move(1);
    });
  }

  /* ── 열기 / 닫기 / 이동 ─────────────────────── */
  function open(idx) {
    cur = idx;
    render();
    wrap.hidden = false;
    document.body.style.overflow = 'hidden';
    wrap.querySelector('.lb-close').focus();
  }

  function close() {
    wrap.hidden = true;
    document.body.style.overflow = '';
  }

  function visibles() {
    return items.filter(function (it) { return it.el.style.display !== 'none'; });
  }

  function move(dir) {
    var vis = visibles();
    if (vis.length <= 1) return;
    var vi = vis.indexOf(items[cur]);
    vi     = (vi + dir + vis.length) % vis.length;
    cur    = items.indexOf(vis[vi]);
    render();
  }

  /* ── 렌더링 ─────────────────────────────────── */
  function render() {
    var d  = items[cur];
    var bg = d.color || '#e8f4eb';

    if (d.src) {
      mediaEl.innerHTML = '<img src="' + d.src + '" alt="' + escHtml(d.title) + '">';
    } else {
      mediaEl.innerHTML = [
        '<div class="lb-ph" style="background:', bg, '">',
          '<svg width="56" height="56" viewBox="0 0 24 24" fill="none"',
               ' stroke="#888" stroke-width="1.1" aria-hidden="true">',
            '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>',
            '<circle cx="12" cy="13" r="4"/>',
          '</svg>',
          '<span>사진 준비 중</span>',
        '</div>'
      ].join('');
    }

    titleEl.textContent   = d.title;
    dateEl.textContent    = d.date;
    captionEl.textContent = d.caption;

    var vis = visibles();
    var vi  = vis.indexOf(items[cur]) + 1;
    counterEl.textContent = vi + ' / ' + vis.length;
  }

  function escHtml(s) {
    return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  /* ── 초기화 ─────────────────────────────────── */
  function init() {
    var els = document.querySelectorAll('.gallery-item');
    if (!els.length) return;
    buildDOM();
    els.forEach(function (el, i) {
      items.push({
        el:      el,
        title:   el.dataset.title   || '',
        date:    el.dataset.date    || '',
        caption: el.dataset.caption || '',
        color:   el.dataset.color   || '#e8f4eb',
        src:     el.dataset.src     || ''
      });
      el.setAttribute('tabindex', '0');
      el.setAttribute('role', 'button');
      el.addEventListener('click', function () { open(i); });
      el.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(i); }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
