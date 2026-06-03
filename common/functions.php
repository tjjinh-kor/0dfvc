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
            'guide'            => '도매시장안내',
            'auctioneer'       => '경매사소개',
            'wholesaler'       => '중도매인소개',
            'wholesaler-store' => '중도매인점포',
            'auction-time'     => '경매시간',
        ]],
        'social'       => ['label' => '사회공헌', 'pages' => [
            'volunteer'      => '곰두리봉사단',
            'naanum'         => '나눔에날후원',
            'fruit-of-love'  => '사랑에열매',
            'kimchi'         => '김장나눔행사',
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

function apiGet(string $endpoint): array {
    $ch = curl_init(API_URL . $endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($code === 200 && $body) ? (json_decode($body, true) ?? []) : [];
}
