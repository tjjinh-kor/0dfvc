'use strict';

/**
 * 탭 컴포넌트
 *
 * HTML 구조:
 *   <div class="tab-wrap">
 *     <ul class="tab-nav">
 *       <li><button class="tab-btn is-active" data-tab="fruit">과일</button></li>
 *       <li><button class="tab-btn" data-tab="veg">채소</button></li>
 *     </ul>
 *     <div class="tab-panel is-active" data-tab="fruit">...</div>
 *     <div class="tab-panel" data-tab="veg">...</div>
 *   </div>
 */
(function () {
  function initTabs(wrap) {
    if (wrap.dataset.tabInit) return;
    wrap.dataset.tabInit = '1';

    var nav    = wrap.querySelector('.tab-nav');
    var btns   = wrap.querySelectorAll('.tab-btn');
    var panels = wrap.querySelectorAll('.tab-panel');

    if (!nav || !btns.length || !panels.length) return;

    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var tabId = btn.dataset.tab;

        btns.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-selected', 'false');
        });
        panels.forEach(function (p) { p.classList.remove('is-active'); });

        btn.classList.add('is-active');
        btn.setAttribute('aria-selected', 'true');

        var target = wrap.querySelector('.tab-panel[data-tab="' + tabId + '"]');
        if (target) target.classList.add('is-active');

        if (history.replaceState) {
          history.replaceState(null, '', '#' + tabId);
        }
      });
    });

    // ARIA 초기 설정
    btns.forEach(function (btn) {
      btn.setAttribute('role', 'tab');
      btn.setAttribute('aria-selected', btn.classList.contains('is-active') ? 'true' : 'false');
    });
    panels.forEach(function (p) { p.setAttribute('role', 'tabpanel'); });
  }

  function restoreFromHash() {
    var hash = location.hash.slice(1);
    if (!hash) return;
    var btn = document.querySelector('.tab-btn[data-tab="' + hash + '"]');
    if (btn) btn.click();
  }

  function _init() {
    document.querySelectorAll('.tab-wrap').forEach(initTabs);
    restoreFromHash();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', _init);
  } else {
    _init();
  }
})();
