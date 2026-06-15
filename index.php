<?php
require_once __DIR__ . '/common/functions.php';
$menu = getCurrentMenu('', '');

$_today     = date('Y-m-d');
$_yesterday = date('Y-m-d', strtotime('-1 day'));

/* ── 1. 시세현황: 오늘 + 전일 비교 ─────────────────────────────────
 *  API: GET /api/prices?date=YYYY-MM-DD
 *  전일 avg_price와 비교해 등락(up/down/same) 결정
 */
$_apiPrices = apiGet('/api/prices?date=' . $_today);
$_apiPYday  = apiGet('/api/prices?date=' . $_yesterday);

$_ydayMap = [];
foreach ($_apiPYday['data'] ?? [] as $_r) {
    $_k = ($_r['divi_name'] ?? '') . '|' . ($_r['sect_name'] ?? '') . '|' . (string)($_r['weight'] ?? '');
    $_ydayMap[$_k] = (int)$_r['avg_price'];
}

$_rawPrices = $_apiPrices['data'] ?? [];

/* 전체 품목 배열 (카드 품목 수 표시용, 원본 API 순서 유지) */
$prices = [];
foreach ($_rawPrices as $_r) {
    $_k   = ($_r['divi_name'] ?? '') . '|' . ($_r['sect_name'] ?? '') . '|' . (string)($_r['weight'] ?? '');
    $_now = (int)$_r['avg_price'];
    $_prev= $_ydayMap[$_k] ?? null;
    $_chg = ($_prev === null) ? 'same'
          : ($_now > $_prev ? 'up' : ($_now < $_prev ? 'down' : 'same'));
    $_wf  = (float)($_r['weight'] ?? 0);
    $_unit= (floor($_wf) == $_wf ? (int)$_wf : $_wf) . 'kg';
    $_nm  = trim($_r['divi_name'] ?? '');
    if (!empty($_r['sect_name'])) $_nm .= '(' . trim($_r['sect_name']) . ')';
    $prices[] = ['name' => $_nm, 'unit' => $_unit, 'price' => number_format($_now), 'change' => $_chg];
}

/* TOP5: avg_price 내림차순 정렬 */
$_top5Raw = $_rawPrices;
usort($_top5Raw, fn($a, $b) => (int)$b['avg_price'] - (int)$a['avg_price']);
$top5Prices = [];
foreach (array_slice($_top5Raw, 0, 5) as $_r) {
    $_k   = ($_r['divi_name'] ?? '') . '|' . ($_r['sect_name'] ?? '') . '|' . (string)($_r['weight'] ?? '');
    $_now = (int)$_r['avg_price'];
    $_prev= $_ydayMap[$_k] ?? null;
    $_chg = ($_prev === null) ? 'same'
          : ($_now > $_prev ? 'up' : ($_now < $_prev ? 'down' : 'same'));
    $_wf  = (float)($_r['weight'] ?? 0);
    $_unit= (floor($_wf) == $_wf ? (int)$_wf : $_wf) . 'kg';
    $_nm  = trim($_r['divi_name'] ?? '');
    if (!empty($_r['sect_name'])) $_nm .= '(' . trim($_r['sect_name']) . ')';
    $top5Prices[] = ['name' => $_nm, 'unit' => $_unit, 'price' => number_format($_now), 'change' => $_chg];
}

/* 시세 더미 폴백 (API 무응답 시) */
if (empty($prices)) {
    $prices = [
        ['name' => '사과(후지)', 'unit' => '10kg', 'price' => '28,000', 'change' => 'up'],
        ['name' => '배(신고)',   'unit' => '15kg', 'price' => '42,000', 'change' => 'same'],
        ['name' => '딸기',       'unit' => '2kg',  'price' => '18,500', 'change' => 'down'],
        ['name' => '감자',       'unit' => '20kg', 'price' => '22,000', 'change' => 'up'],
        ['name' => '양파',       'unit' => '20kg', 'price' => '15,000', 'change' => 'same'],
    ];
    $top5Prices = $prices;
}

/* ── 2. 반입물량: 오늘 기준 집계 ────────────────────────────────────
 *  API: GET /api/receipt?date=YYYY-MM-DD
 *  connected=false 이면 카드에 "연동 예정" 표시
 */
$receiptMeta = ['connected' => false, 'count' => 0, 'total_qty' => 0];
$_apiRcpt    = apiGet('/api/receipt?date=' . $_today);
if (!empty($_apiRcpt['data']) && is_array($_apiRcpt['data'])) {
    $receiptMeta['connected'] = true;
    $receiptMeta['count']     = (int)($_apiRcpt['meta']['count'] ?? count($_apiRcpt['data']));
    $receiptMeta['total_qty'] = (int)array_sum(array_column($_apiRcpt['data'], 'quantity'));
}

/* ── 3. 공지사항 + 히어로 공지패널 (동일 API 재사용) ────────────────
 *  API: GET /api/notice?per_page=5
 *  정렬: is_pinned DESC, created_at DESC
 */
$notices     = [];
$heroNotices = [];
$_apiHN      = apiGet('/api/notice?per_page=5');
if (!empty($_apiHN['data']) && is_array($_apiHN['data'])) {
    foreach (array_slice($_apiHN['data'], 0, 5) as $_n) {
        $_date = substr((string)($_n['created_at'] ?? ''), 0, 10);
        $notices[]    = ['id' => (int)$_n['id'], 'title' => (string)$_n['title'], 'date' => $_date];
        $heroNotices[] = [
            'id'         => (int)$_n['id'],
            'badge'      => !empty($_n['is_pinned']) ? '중요' : '공지',
            'badge_class'=> !empty($_n['is_pinned']) ? 'badge-red' : 'badge-green',
            'title'      => (string)$_n['title'],
            'date'       => $_date,
        ];
    }
}
/* 공지 더미 폴백 */
if (empty($heroNotices)) {
    $heroNotices = [
        ['id' => 5, 'badge' => '경매안내', 'badge_class' => 'badge-orange', 'title' => '2026년 하절기 경매시간 변경 안내',    'date' => '2026-05-28'],
        ['id' => 4, 'badge' => '휴장안내', 'badge_class' => 'badge-red',    'title' => '7월 휴장일 안내 (7/6, 7/20)',         'date' => '2026-05-20'],
        ['id' => 3, 'badge' => '시스템',   'badge_class' => 'badge-green',  'title' => '시스템 점검 안내 (6/28 02:00~05:00)', 'date' => '2026-05-12'],
        ['id' => 2, 'badge' => '공지',     'badge_class' => 'badge-green',  'title' => '2026년 김장나눔 행사 참가자 모집',     'date' => '2026-04-30'],
        ['id' => 1, 'badge' => '공지',     'badge_class' => 'badge-green',  'title' => '홈페이지 개편 및 서비스 오픈 안내',    'date' => '2026-04-15'],
    ];
}
if (empty($notices)) {
    $notices = [
        ['id' => 5, 'title' => '2026년 하절기 경매시간 변경 안내',       'date' => '2026-05-28'],
        ['id' => 4, 'title' => '도매시장 이용자 대상 위생교육 실시 안내', 'date' => '2026-05-20'],
        ['id' => 3, 'title' => '대전청과(주) 신규 중도매인 모집 공고',   'date' => '2026-05-12'],
        ['id' => 2, 'title' => '2026년 김장나눔 행사 참가자 모집',        'date' => '2026-04-30'],
        ['id' => 1, 'title' => '홈페이지 개편 및 서비스 오픈 안내',       'date' => '2026-04-15'],
    ];
}

/* ── 4. 사회공헌 메인 미리보기 ──────────────────────────────────────
 *  API: GET /api/social-gallery?mode=main
 *  volunteer · sharing 카테고리별 최신 1건 (id/title/event_date/caption/image_url)
 *  지역사회후원(fruit-of-love)은 social_gallery 테이블 미연동 → 항상 기본값
 */
$_socialMain = apiGet('/api/social-gallery?mode=main');
$_socialData = $_socialMain['data'] ?? [];

/* 카테고리별 기본값 (API 미응답 또는 자료 없을 때 폴백) */
$_sDef = [
    'volunteer' => [
        'link'    => BASE_PATH . '/social/volunteer.php',
        'cat'     => '복지관후원',
        'icon'    => 'green',
        'title'   => '매월 신선한 농산물을 정기적으로 기부하여 이웃의 건강을 지원합니다.',
        'caption' => '대전 유성구 노인복지관에 제철 농산물을 전달하여 지역 어르신들의 건강한 식생활을 돕고 있습니다.',
    ],
    'sharing' => [
        'link'    => BASE_PATH . '/social/kimchi.php',
        'cat'     => '나눔행사',
        'icon'    => 'purple',
        'title'   => '김장나눔, 재정안내 등 다양한 나눔 활동으로 따뜻한 사회를 만듭니다.',
        'caption' => '지역 주민과 함께하는 나눔 행사를 통해 따뜻한 마음을 전하고 있습니다.',
    ],
    'fruit' => [
        'link'    => BASE_PATH . '/social/fruit-of-love.php',
        'cat'     => '지역사회후원',
        'icon'    => 'orange',
        'title'   => '사랑의열매, 대덕구청 등 지역사회 공헌 활동을 지속적으로 이어갑니다.',
        'caption' => '지역의 복지 향상과 상생 발전을 위해 다양한 후원 활동을 진행하고 있습니다.',
    ],
];

/* API 데이터와 기본값 병합 */
$socialCards = [];
foreach (['volunteer', 'sharing'] as $_cat) {
    $_api = $_socialData[$_cat] ?? null;
    $socialCards[$_cat] = [
        'link'       => $_sDef[$_cat]['link'],
        'cat'        => $_sDef[$_cat]['cat'],
        'icon'       => $_sDef[$_cat]['icon'],
        'title'      => (!empty($_api['title']))      ? $_api['title']      : $_sDef[$_cat]['title'],
        'caption'    => (!empty($_api['caption']))    ? $_api['caption']    : $_sDef[$_cat]['caption'],
        'event_date' => $_api['event_date'] ?? null,
        'image_url'  => $_api['image_url']  ?? '',
    ];
}
/* 지역사회후원 — social_gallery에 카테고리 없음, 항상 기본값 */
$socialCards['fruit'] = array_merge($_sDef['fruit'], ['event_date' => null, 'image_url' => '']);

$isHome = true;
require_once __DIR__ . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/main.css">

<!-- ===================== 1. 메인 비주얼 슬라이더 ===================== -->
<section class="home-hero" aria-label="메인 비주얼">
    <div class="hero-slider">
        <div class="hero-track" id="heroTrack">
            <div class="hero-slide slide-01"></div>
            <div class="hero-slide slide-02"></div>
            <div class="hero-slide slide-03"></div>
        </div>

        <button class="hero-arrow hero-prev" id="heroPrev" aria-label="이전 슬라이드">&#10094;</button>
        <button class="hero-arrow hero-next" id="heroNext" aria-label="다음 슬라이드">&#10095;</button>

        <div class="hero-dots" id="heroDots">
            <button class="dot active" data-index="0" aria-label="슬라이드 1"></button>
            <button class="dot"        data-index="1" aria-label="슬라이드 2"></button>
            <button class="dot"        data-index="2" aria-label="슬라이드 3"></button>
        </div>
    </div>

    <!-- 히어로 오버레이: 좌측 문구 + 하단 공지 배너 -->
    <div class="hero-overlay">
        <div class="inner hero-overlay-inner">
            <!-- 좌측 히어로 문구 -->
            <div class="hero-left">
                <p class="hero-sub">신선한 농산물이 모이는 곳,<br>공정한 경매가 시작되는 시장</p>
                <h2 class="hero-main-title">대전청과</h2>
                <p class="hero-desc">생산자와 소비자를 연결하는 유통의 중심,<br>대전청과가 함께합니다.</p>
                <a href="<?= BASE_PATH ?>/company/greeting.php" class="hero-cta">회사소개 바로가기 →</a>
            </div>
        </div>

        <!-- 하단 공지 배너 카드 -->
        <div class="hero-notice-panel">
            <div class="hnp-slides" id="hnpSlides">
                <?php foreach ($heroNotices as $i => $n): ?>
                <div class="hnp-slide<?= $i === 0 ? ' is-active' : '' ?>">
                    <p class="hnp-card-title"><a href="<?= BASE_PATH ?>/support/notice-view.php?id=<?= (int)$n['id'] ?>"><?= htmlspecialchars($n['title']) ?></a></p>
                    <div class="hnp-banner-meta">
                        <span class="hnp-cat <?= htmlspecialchars($n['badge_class']) ?>"><?= htmlspecialchars($n['badge']) ?></span>
                        <span class="hnp-sep" aria-hidden="true">·</span>
                        <span class="hnp-date"><?= htmlspecialchars($n['date']) ?></span>
                    </div>
                    <a href="<?= BASE_PATH ?>/support/notice-view.php?id=<?= (int)$n['id'] ?>" class="hnp-readmore">자세히보기 ›</a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($heroNotices) > 1): ?>
            <div class="hnp-dots" id="hnpDots">
                <?php foreach ($heroNotices as $i => $n): ?>
                <button class="hnp-dot<?= $i === 0 ? ' is-active' : '' ?>" data-idx="<?= $i ?>" aria-label="공지 <?= $i + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="home-middle">
<!-- ===================== 2. 실시간 시장 정보 허브 ===================== -->
<section class="hm-dashboard" aria-label="실시간 시장 정보">
<div class="inner hm-inner">

    <!-- 헤더 -->
    <header class="hm-head">
        <div class="hm-head-main">
            <span class="hm-eyebrow">REAL-TIME MARKET</span>
            <h2 class="hm-title">실시간 시장 정보</h2>
            <p class="hm-subtitle">대전청과의 주요 시장 정보를 한눈에 확인하세요</p>
        </div>
        <div class="hm-head-aside">
            <span class="hm-date-chip">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8"  y1="2" x2="8"  y2="6"/>
                    <line x1="3"  y1="10" x2="21" y2="10"/>
                </svg>
                기준일 <strong><?= date('Y-m-d') ?></strong>
            </span>
        </div>
    </header>

    <!-- 카드 4개 -->
    <div class="hm-cards">

        <!-- 오늘 시세 -->
        <a href="<?= BASE_PATH ?>/distribution/price.php" class="hm-card hm-card--primary">
            <div class="hm-card-hd">
                <div class="hm-card-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                        <polyline points="17 6 23 6 23 12"/>
                    </svg>
                </div>
                <span class="hm-card-label">오늘 시세 품목</span>
            </div>
            <div class="hm-card-num">
                <strong class="hm-card-val"><?= count($prices) ?></strong>
                <span class="hm-card-unit">개 품종</span>
            </div>
            <div class="hm-card-chg-row">
                <?php if (!empty($prices)): $tp = $prices[0]; ?>
                <span class="hm-tag hm-tag--<?= htmlspecialchars($tp['change']) ?>">
                    <?= $tp['change'] === 'up' ? '▲ 상승' : ($tp['change'] === 'down' ? '▼ 하락' : '– 보합') ?>
                </span>
                <span class="hm-chg-label"><?= htmlspecialchars($tp['name']) ?> 기준</span>
                <?php endif; ?>
            </div>
            <span class="hm-card-go">시세현황 →</span>
        </a>

        <!-- 반입물량 -->
        <a href="<?= BASE_PATH ?>/distribution/volume.php" class="hm-card">
            <div class="hm-card-hd">
                <div class="hm-card-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="21 8 21 21 3 21 3 8"/>
                        <rect x="1" y="3" width="22" height="5"/>
                        <line x1="10" y1="12" x2="14" y2="12"/>
                    </svg>
                </div>
                <span class="hm-card-label">반입물량</span>
            </div>
            <?php if ($receiptMeta['connected']): ?>
            <div class="hm-card-num">
                <strong class="hm-card-val"><?= number_format($receiptMeta['total_qty']) ?></strong>
                <span class="hm-card-unit">박스</span>
            </div>
            <div class="hm-card-chg-row">
                <span class="hm-tag hm-tag--neutral"><?= number_format($receiptMeta['count']) ?>건 반입</span>
            </div>
            <?php else: ?>
            <div class="hm-card-num hm-card-num--muted">
                <strong class="hm-card-val">–</strong>
            </div>
            <div class="hm-card-chg-row">
                <span class="hm-tag hm-tag--neutral">연동 예정</span>
            </div>
            <?php endif; ?>
            <span class="hm-card-go">반입물량 →</span>
        </a>

        <!-- 실시간 경매 -->
        <a href="<?= BASE_PATH ?>/distribution/auction-live.php" class="hm-card">
            <div class="hm-card-hd">
                <div class="hm-card-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <span class="hm-card-label">실시간 경매</span>
                <span class="hm-badge-live">LIVE</span>
            </div>
            <div class="hm-card-num hm-card-num--muted">
                <strong class="hm-card-val">–</strong>
            </div>
            <div class="hm-card-chg-row">
                <span class="hm-tag hm-tag--neutral">경매 진행 중</span>
            </div>
            <span class="hm-card-go">실시간 경매 →</span>
        </a>

        <!-- AI 품목동향 -->
        <a href="<?= BASE_PATH ?>/distribution/price.php" class="hm-card">
            <div class="hm-card-hd">
                <div class="hm-card-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="4" y="4" width="16" height="16" rx="2"/>
                        <rect x="9" y="9" width="6" height="6"/>
                        <line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/>
                        <line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/>
                        <line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/>
                        <line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/>
                    </svg>
                </div>
                <span class="hm-card-label">AI 품목동향</span>
            </div>
            <div class="hm-card-num hm-card-num--muted">
                <strong class="hm-card-val">–</strong>
            </div>
            <div class="hm-card-chg-row">
                <span class="hm-tag hm-tag--neutral">연결 예정</span>
            </div>
            <span class="hm-card-go">AI 분석 데이터 준비 중 →</span>
        </a>

    </div><!-- /.hm-cards -->

    <!-- 2열 정보 패널 -->
    <div class="hm-body">

        <!-- 좌: 주요 품목 시세 TOP5 -->
        <div class="hm-prices-col">
            <div class="hm-col-hd">
                <span class="hm-col-title">주요 품목 시세 <em>TOP 5</em></span>
                <span class="hm-col-date">기준일 <?= date('Y-m-d') ?></span>
                <a href="<?= BASE_PATH ?>/distribution/price.php" class="hm-col-more">전체보기 →</a>
            </div>
            <ul class="hm-top5">
                <?php if (empty($top5Prices)): ?>
                <li class="hm-top5-empty">
                    <span>오늘의 시세 데이터가 없습니다</span>
                    <small>기준일: <?= $_today ?></small>
                </li>
                <?php else: ?>
                <?php foreach ($top5Prices as $i => $p): ?>
                <li class="hm-top5-row">
                    <span class="hm-t5-rank"><?= sprintf('%02d', $i + 1) ?></span>
                    <div class="hm-t5-info">
                        <strong class="hm-t5-name"><?= htmlspecialchars($p['name']) ?></strong>
                        <span class="hm-t5-spec"><?= htmlspecialchars($p['unit']) ?></span>
                    </div>
                    <span class="hm-t5-price"><?= htmlspecialchars($p['price']) ?>원</span>
                    <span class="hm-t5-chg hm-t5-chg--<?= htmlspecialchars($p['change']) ?>">
                        <?= $p['change'] === 'up' ? '▲' : ($p['change'] === 'down' ? '▼' : '–') ?>
                    </span>
                </li>
                <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>

        <!-- 우: 공지사항 -->
        <div class="hm-notices-col">
            <div class="hm-col-hd">
                <span class="hm-col-title">공지사항</span>
                <a href="<?= BASE_PATH ?>/support/notice.php" class="hm-col-more">전체보기 →</a>
            </div>
            <ul class="hm-notice-slim">
                <?php foreach ($notices as $n): ?>
                <?php $_isNew = (!empty($n['date']) && strtotime($n['date']) >= strtotime('-14 days')); ?>
                <li>
                    <a href="<?= BASE_PATH ?>/support/notice-view.php?id=<?= (int)$n['id'] ?>">
                        <span class="hm-ns-left">
                            <?php if ($_isNew): ?><span class="hm-notice-badge">NEW</span><?php endif; ?>
                            <span class="hm-ns-title"><?= htmlspecialchars($n['title']) ?></span>
                        </span>
                        <span class="hm-ns-date"><?= htmlspecialchars($n['date']) ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div><!-- /.hm-body -->

</div><!-- /.hm-inner -->
</section>
</div>

<!-- ===================== 4. 사회공헌 활동 ===================== -->
<section class="home-social">
    <div class="inner hs-inner">

        <div class="home-social-head">
            <div class="hs-head-main">
                <span class="hs-eyebrow">SOCIAL CONTRIBUTION</span>
                <h2>사회공헌 활동</h2>
                <p>대전청과(주)는 지역사회와 함께 따뜻한 나눔을 실천합니다</p>
            </div>
            <a href="<?= BASE_PATH ?>/social/volunteer.php" class="hs-view-all">전체보기 →</a>
        </div>

        <div class="social-list">
        <?php
        $_slIcons = [
            'green'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
            'purple' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
            'orange' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        ];
        foreach ($socialCards as $_cKey => $_card):
            $_dateStr = $_card['event_date'] ? str_replace('-', '.', substr($_card['event_date'], 0, 10)) : '';
        ?>
        <a href="<?= htmlspecialchars($_card['link']) ?>" class="sl-row sl-cat-<?= htmlspecialchars($_card['icon']) ?>">

            <!-- 좌: 썸네일 (없으면 기본 이미지, 로딩 실패 시도 기본 이미지로 대체) -->
            <?php $_defaultImg = BASE_PATH . '/assets/images/social/community-default.jpg'; ?>
            <div class="sl-thumb">
                <img src="<?= !empty($_card['image_url']) ? htmlspecialchars($_card['image_url']) : $_defaultImg ?>"
                     alt="<?= htmlspecialchars($_card['cat']) ?> 활동사진"
                     loading="lazy"
                     onerror="this.onerror=null;this.src='<?= $_defaultImg ?>'">
            </div>

            <!-- 중: 아이콘 + 카테고리명 -->
            <div class="sl-icon-col">
                <div class="sl-icon-box ic-<?= htmlspecialchars($_card['icon']) ?>">
                    <?= $_slIcons[$_card['icon']] ?>
                </div>
                <span class="sl-cat-label"><?= htmlspecialchars($_card['cat']) ?></span>
            </div>

            <!-- 우: 제목 / 설명 / 메타 / CTA -->
            <div class="sl-body">
                <h3 class="sl-title"><?= htmlspecialchars($_card['title']) ?></h3>
                <?php if (!empty($_card['caption'])): ?>
                <p class="sl-desc"><?= htmlspecialchars($_card['caption']) ?></p>
                <?php endif; ?>
                <?php if ($_dateStr): ?>
                <div class="sl-meta">
                    <span class="sl-meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <?= htmlspecialchars($_dateStr) ?>
                    </span>
                </div>
                <?php endif; ?>
                <span class="sl-cta">자세히 보기 →</span>
            </div>

        </a>
        <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ===================== 5. 관련기관 및 협력사 ===================== -->
<section class="home-partners">
    <div class="inner hp-inner">

        <div class="hp-head">
            <div class="hp-head-left">
                <span class="hp-accent-bar"></span>
                <h2 class="hp-title">관련기관 및 협력사</h2>
                <p class="hp-desc">대전청과는 다양한 관련기관 및 협력사와 함께 안정적인 농산물 유통 환경을 만들어가고 있습니다.</p>
            </div>
        </div>

        <div class="hp-slider-wrap">
            <button class="hp-arrow" id="hpPrev" aria-label="이전">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none"><path d="M13 4l-6 6 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>

            <div class="hp-viewport">
                <div class="hp-track" id="hpTrack">

                    <!-- 슬라이드 1 -->
                    <div class="hp-slide">
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#1a5c2a,#2d8a42)"><span>aT</span></div>
                            <p class="hp-logo-name">AT한국농수산물<br>유통공사</p>
                        </div>
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#1565c0,#1976d2)"><span>대전</span></div>
                            <p class="hp-logo-name">대전광역시</p>
                        </div>
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#2e7d32,#43a047)"><span>대덕</span></div>
                            <p class="hp-logo-name">대덕구청</p>
                        </div>
                    </div>

                    <!-- 슬라이드 2 -->
                    <div class="hp-slide">
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#0d47a1,#1565c0)"><span>오정</span></div>
                            <p class="hp-logo-name">오정도매시장<br>관리사무소</p>
                        </div>
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#33691e,#558b2f)"><span>農振</span></div>
                            <p class="hp-logo-name">농촌진흥청</p>
                        </div>
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#bf360c,#e64a19)"><span>봉사</span></div>
                            <p class="hp-logo-name">(사)한국곰두리<br>봉사회</p>
                        </div>
                    </div>

                    <!-- 슬라이드 3 -->
                    <div class="hp-slide">
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#4a148c,#6a1b9a)"><span>복지</span></div>
                            <p class="hp-logo-name">대덕구<br>노인종합복지관</p>
                        </div>
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#1565c0,#1976d2)"><span>오정동</span></div>
                            <p class="hp-logo-name">대덕구오정동<br>행정복지센터</p>
                        </div>
                        <div class="hp-logo-item">
                            <div class="hp-logo-mark" style="background:linear-gradient(135deg,#b71c1c,#c62828)"><span>송헌</span></div>
                            <p class="hp-logo-name">송헌복지회</p>
                        </div>
                    </div>

                </div>
            </div>

            <button class="hp-arrow" id="hpNext" aria-label="다음">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none"><path d="M7 4l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>

        <div class="hp-dots" id="hpDots">
            <button class="hp-dot hp-dot--active" data-idx="0" aria-label="1번 슬라이드"></button>
            <button class="hp-dot" data-idx="1" aria-label="2번 슬라이드"></button>
            <button class="hp-dot" data-idx="2" aria-label="3번 슬라이드"></button>
        </div>

    </div>
</section>

<script>
(function () {
    'use strict';
    var track  = document.getElementById('heroTrack');
    var slides = track.querySelectorAll('.hero-slide');
    var dots   = Array.prototype.slice.call(document.querySelectorAll('#heroDots .dot'));
    var total  = slides.length;
    var cur    = 0;
    var timer;
    var sliding = false;

    // 슬라이드 앞뒤에 클론 추가 (무한루프)
    var firstClone = slides[0].cloneNode(true);
    var lastClone  = slides[total - 1].cloneNode(true);
    track.appendChild(firstClone);
    track.insertBefore(lastClone, slides[0]);

    // track 너비: (total+2)개
    track.style.width = ((total + 2) * 100) + '%';
    Array.prototype.slice.call(track.children).forEach(function(s) {
        s.style.width = (100 / (total + 2)) + '%';
    });

    // 초기 위치: index 1 (실제 첫 슬라이드)
    var pos = 1;
    track.style.transition = 'none';
    track.style.transform  = 'translateX(-' + (pos * (100 / (total + 2))) + '%)';
    slides[0].classList.add('is-active');

    function goTo(idx) {
        if (sliding) return;
        sliding = true;
        pos = idx + 1; // 클론 때문에 +1 오프셋
        track.style.transition = 'transform .7s cubic-bezier(.4,0,.2,1)';
        track.style.transform  = 'translateX(-' + (pos * (100 / (total + 2))) + '%)';
        cur = ((idx % total) + total) % total;
        dots.forEach(function(d, i) { d.classList.toggle('active', i === cur); });
        Array.prototype.slice.call(slides).forEach(function(s) { s.classList.remove('is-active'); });
        slides[cur].classList.add('is-active');
    }

    track.addEventListener('transitionend', function () {
        // 클론에서 실제 슬라이드로 순간이동
        if (pos === 0) {
            track.style.transition = 'none';
            pos = total;
            track.style.transform = 'translateX(-' + (pos * (100 / (total + 2))) + '%)';
        } else if (pos === total + 1) {
            track.style.transition = 'none';
            pos = 1;
            track.style.transform = 'translateX(-' + (pos * (100 / (total + 2))) + '%)';
        }
        sliding = false;
    });

    function resetTimer() {
        clearInterval(timer);
        timer = setInterval(function () { goTo(cur + 1); }, 4500);
    }

    document.getElementById('heroNext').addEventListener('click', function () { goTo(cur + 1); resetTimer(); });
    document.getElementById('heroPrev').addEventListener('click', function () { goTo(cur - 1); resetTimer(); });
    dots.forEach(function (d) {
        d.addEventListener('click', function () { goTo(parseInt(d.dataset.index, 10)); resetTimer(); });
    });

    resetTimer();
}());

// 공지 슬라이더
(function () {
    var slides = Array.prototype.slice.call(document.querySelectorAll('.hnp-slide'));
    var dots   = Array.prototype.slice.call(document.querySelectorAll('.hnp-dot'));
    if (slides.length <= 1) return;
    var cur = 0, timer;

    function showSlide(idx) {
        slides[cur].classList.remove('is-active');
        if (dots[cur]) dots[cur].classList.remove('is-active');
        cur = ((idx % slides.length) + slides.length) % slides.length;
        slides[cur].classList.add('is-active');
        if (dots[cur]) dots[cur].classList.add('is-active');
    }

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            showSlide(parseInt(dot.dataset.idx, 10));
            resetNoticeTimer();
        });
    });

    function resetNoticeTimer() {
        clearInterval(timer);
        timer = setInterval(function () { showSlide(cur + 1); }, 4000);
    }

    resetNoticeTimer();
}());

// 관련기관 협력사 슬라이더
(function () {
    var track   = document.getElementById('hpTrack');
    var dots    = Array.prototype.slice.call(document.querySelectorAll('#hpDots .hp-dot'));
    var prevBtn = document.getElementById('hpPrev');
    var nextBtn = document.getElementById('hpNext');
    if (!track || !prevBtn || !nextBtn) return;

    var total = 3;
    var cur   = 0;
    var timer;

    function goTo(idx) {
        cur = ((idx % total) + total) % total;
        track.style.transform = 'translateX(-' + (cur * 100) + '%)';
        dots.forEach(function (d, i) {
            d.classList.toggle('hp-dot--active', i === cur);
        });
    }

    function startAuto() {
        clearInterval(timer);
        timer = setInterval(function () { goTo(cur + 1); }, 3500);
    }

    prevBtn.addEventListener('click', function () { goTo(cur - 1); startAuto(); });
    nextBtn.addEventListener('click', function () { goTo(cur + 1); startAuto(); });
    dots.forEach(function (d) {
        d.addEventListener('click', function () {
            goTo(parseInt(d.dataset.idx, 10));
            startAuto();
        });
    });

    startAuto();
}());

// 대시보드 탭 전환
(function () {
    var tabs     = Array.prototype.slice.call(document.querySelectorAll('.hm-tab-btn'));
    var panels   = Array.prototype.slice.call(document.querySelectorAll('.hm-panel-body'));
    var moreLink = document.getElementById('hm-panel-more-link');
    if (!tabs.length) return;

    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-panel');
            var more   = btn.getAttribute('data-more');

            tabs.forEach(function (b) {
                b.classList.remove('is-active');
                b.setAttribute('aria-selected', 'false');
            });
            panels.forEach(function (p) { p.classList.remove('is-active'); });

            btn.classList.add('is-active');
            btn.setAttribute('aria-selected', 'true');
            var panel = document.getElementById(target);
            if (panel) panel.classList.add('is-active');
            if (moreLink && more) moreLink.href = more;
        });
    });
}());
</script>

<script src="<?= BASE_PATH ?>/assets/js/snapscroll.js"></script>
<?php require_once __DIR__ . '/common/footer.php'; ?>
