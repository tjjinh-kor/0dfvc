<?php
require_once __DIR__ . '/../config/env.php';

function getCurrentMenu(string $section, string $page): array {
    $menus = [
        'company'      => ['label' => '회사소개', 'pages' => [
            'greeting'       => '인사말',
            'history'        => '연혁',
            'organization'   => '조직도',
            'disclosure'     => '경영공시',
            'store'          => '매장구성',
            'news'           => '회사소식',
            'location'       => '찾아오시는길',
        ]],
        'distribution' => ['label' => '유통정보', 'pages' => [
            'price'          => '시세현황',
            'trend'          => '품목별동향',
            'auction-live'   => '실시간경매현황',
            'volume'         => '반입물량',
            'e-invoice'      => '전자송품장',
            'online-market'  => '온라인도매시장',
        ]],
        'market'       => ['label' => '시장정보', 'pages' => [
            'guide'        => '도매시장안내',
            'auctioneer'   => '경매사소개',
            'wholesaler'   => '중도매인소개',
            'auction-time' => '경매시간',
        ]],
        'social'       => ['label' => '사회공헌', 'pages' => [
            'volunteer'      => '복지관후원',
            'kimchi'         => '나눔행사',
            'fruit-of-love'  => '지역사회후원',
        ]],
        'support'      => ['label' => '고객지원', 'pages' => [
            'notice'         => '공지사항',
            'inquiry'        => '문의하기',
            'unclaimed'      => '미수령상품대공시',
            'unfit-produce'  => '부적합농산물공시',
            'sitemap'        => '사이트맵',
        ]],
    ];

    return [
        'section'      => $section,
        'page'         => $page,
        'sectionLabel' => $menus[$section]['label'] ?? '',
        'pageLabel'    => $menus[$section]['pages'][$page] ?? '',
        'menus'        => $menus,
    ];
}

/**
 * UTF-8 문자열의 첫 번째 문자 반환.
 * mbstring 없이도 UTF-8 바이트 시퀀스를 직접 읽어 한글 깨짐 없이 동작.
 */
function str_first_char(string $str, string $default = '?'): string {
    $str = ltrim($str);
    if ($str === '') return $default;
    if (function_exists('mb_substr')) {
        return mb_substr($str, 0, 1, 'UTF-8');
    }
    // mbstring 없음 → UTF-8 바이트 길이로 첫 코드포인트 추출
    $b = ord($str[0]);
    if ($b < 0x80) return $str[0];                                      // 1바이트 ASCII
    if ($b < 0xE0) return strlen($str) >= 2 ? substr($str, 0, 2) : $default; // 2바이트
    if ($b < 0xF0) return strlen($str) >= 3 ? substr($str, 0, 3) : $default; // 3바이트 (한글 포함)
    return strlen($str) >= 4 ? substr($str, 0, 4) : $default;           // 4바이트 (이모지 등)
}

function apiGet(string $endpoint): array {
    $url = API_URL . $endpoint;

    // 1순위: cURL
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code === 200 && $body) {
            return json_decode($body, true) ?? [];
        }
        return [];
    }

    // 2순위: file_get_contents (allow_url_fopen 활성화 필요)
    if (ini_get('allow_url_fopen')) {
        $ctx  = stream_context_create(['http' => [
            'method'        => 'GET',
            'header'        => "Accept: application/json\r\n",
            'timeout'       => 10,
            'ignore_errors' => true,
        ]]);
        $body = @file_get_contents($url, false, $ctx);
        if ($body !== false) {
            return json_decode($body, true) ?? [];
        }
        return [];
    }

    // 3순위: 양쪽 모두 불가 → 빈 배열 반환 (fatal error 방지)
    error_log('[DJCG] apiGet: curl 및 allow_url_fopen 모두 비활성. endpoint=' . $endpoint);
    return [];
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
