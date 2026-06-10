<?php
/*
 * 환경 자동 감지 — 로컬 / 스테이징 / 운영 설정 분기
 *
 * - 로컬:      localhost / 127.0.0.1
 * - 스테이징:  www.djcg.co.kr/new/  (SCRIPT_NAME이 /new/로 시작)
 * - 운영:      www.djcg.co.kr/      (루트 배포)
 *
 * 루트 이전 시 코드 변경 불필요 — SCRIPT_NAME 기반 자동 분기됨.
 */

// ── 파일시스템 루트 (PHP include 경로용)
define('APP_ROOT', dirname(__DIR__));

// ── 환경 감지 (HTTP_HOST는 포트 포함 가능 — localhost:8000 등 → 포트 제거 후 비교)
$_djcg_host    = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost')[0]);
$_djcg_isLocal = in_array($_djcg_host, ['localhost', '127.0.0.1', '::1'], true)
              || strpos($_djcg_host, '.local') !== false
              || strpos($_djcg_host, '.test')  !== false;

$_djcg_script    = $_SERVER['SCRIPT_NAME'] ?? '';
$_djcg_isStaging = !$_djcg_isLocal && strpos($_djcg_script, '/new/') === 0;

define('APP_ENV',   $_djcg_isLocal ? 'development' : 'production');
define('APP_DEBUG', $_djcg_isLocal);

// ── URL / 경로 설정
define('SITE_NAME', '대전청과(주)');

if ($_djcg_isLocal) {
    define('BASE_PATH', '');
    define('SITE_URL',  'http://localhost');
    define('API_URL',   'http://localhost:8001');
} elseif ($_djcg_isStaging) {
    define('BASE_PATH', '/new');
    define('SITE_URL',  'https://www.djcg.co.kr/new');
    define('API_URL',   'https://www.djcg.co.kr/new_api');
} else {
    define('BASE_PATH', '');
    define('SITE_URL',  'https://www.djcg.co.kr');
    define('API_URL',   'https://api.djcg.co.kr');
}

// ── DB 설정 (API config/db.php 와 동일한 방식)
define('DB_NAME',    'dbxzonesfvc');
define('DB_USER',    'xzonesfvc');
define('DB_PASS',    '23285310x!');
define('DB_CHARSET', 'utf8mb4');

if ($_djcg_isLocal) {
    // 로컬 개발: 가비아 원격 DB 직접 연결 (로컬에 MySQL 없음)
    define('DB_HOST', '211.47.74.49');
} else {
    // 운영(가비아 공유호스팅): MySQL 은 localhost 고정
    define('DB_HOST', 'localhost');
}

unset($_djcg_host, $_djcg_isLocal, $_djcg_script, $_djcg_isStaging);
