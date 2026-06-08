/* API 베이스 URL — 로컬(Apache / PHP 내장서버) / 운영 자동 분기 */
(function (global) {
  var host  = location.hostname;
  var lhost = location.host;      // hostname:port 형태
  var path  = location.pathname;
  var isLoc = (host === 'localhost' || host === '127.0.0.1' || host === '');
  var isNew = !isLoc && path.indexOf('/new/') === 0;

  var apiBase;
  if (!isLoc) {
    /* 운영 환경 */
    apiBase = isNew ? 'https://www.djcg.co.kr/new_api' : 'https://api.djcg.co.kr';
  } else if (lhost === 'localhost:8000' || lhost === 'localhost:8001'
          || lhost === '127.0.0.1:8000' || lhost === '127.0.0.1:8001') {
    /* PHP 내장 서버 로컬 개발: 프론트 8000 → API 8001 */
    apiBase = 'http://localhost:8001';
  } else {
    /* Apache 로컬: 포트 80, 0dfvc_api 서브디렉터리 */
    apiBase = 'http://localhost/0dfvc_api';
  }

  global.AppConfig = {
    API_BASE: apiBase,
    IS_DEV:   isLoc,
  };
}(window));
