/* 유통정보 페이지 공통 유틸리티 */
(function (global) {

  global.Dist = {

    /* ── 스피너 ──────────────────────────── */
    showSpinner: function (id) {
      var el = document.getElementById(id || 'spinner');
      if (el) el.style.display = 'flex';
    },
    hideSpinner: function (id) {
      var el = document.getElementById(id || 'spinner');
      if (el) el.style.display = 'none';
    },

    /* ── 에러 ────────────────────────────── */
    showError: function (msg, id) {
      var el = document.getElementById(id || 'page-error');
      if (!el) return;
      var m = el.querySelector('.err-msg');
      if (m) m.textContent = msg || '데이터를 불러오는 데 실패했습니다.';
      el.style.display = 'block';
    },
    hideError: function (id) {
      var el = document.getElementById(id || 'page-error');
      if (el) el.style.display = 'none';
    },

    /* ── API fetch (Promise 반환) ─────────── */
    apiFetch: function (endpoint, params) {
      var url = AppConfig.API_BASE + endpoint;
      if (params && Object.keys(params).length) {
        url += '?' + new URLSearchParams(params).toString();
      }
      return fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(function (r) {
          if (!r.ok) throw new Error('HTTP ' + r.status);
          return r.json();
        });
    },

    /* ── 포맷 유틸 ───────────────────────── */
    num: function (n) {
      return Number(n).toLocaleString('ko-KR');
    },
    today: function () {
      return new Date().toISOString().split('T')[0];
    },
    dateAgo: function (n) {
      var d = new Date();
      d.setDate(d.getDate() - n);
      return d.toISOString().split('T')[0];
    },
    timeStr: function () {
      return new Date().toLocaleTimeString('ko-KR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    },

    /* ── 더미 데이터 알림 (개발 환경) ────── */
    showDevNotice: function (id) {
      var el = document.getElementById(id || 'dev-notice');
      if (el && AppConfig.IS_DEV) el.style.display = 'flex';
    },

    /* ── 필터 탭 초기화 ─────────────────── */
    initTabs: function (containerSelector, onChange) {
      var btns = document.querySelectorAll(containerSelector + ' .filter-tab');
      btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          btns.forEach(function (b) { b.classList.remove('is-active'); });
          btn.classList.add('is-active');
          if (onChange) onChange(btn.dataset.val);
        });
      });
    },
  };

}(window));
