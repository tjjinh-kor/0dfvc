/* API 베이스 URL — 로컬 / 스테이징(/new_api/) / 운영 자동 분기 */
(function (global) {
  var host  = location.hostname;
  var path  = location.pathname;
  var isLoc = (host === 'localhost' || host === '127.0.0.1' || host === '');
  var isNew = !isLoc && path.indexOf('/new/') === 0;
  global.AppConfig = {
    API_BASE: isLoc ? 'http://localhost/0dfvc_api'
            : isNew ? 'https://www.djcg.co.kr/new_api'
                    : 'https://api.djcg.co.kr',
    IS_DEV: isLoc,
  };
}(window));
