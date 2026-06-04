<?php
require_once __DIR__ . '/common/functions.php';
$menu = getCurrentMenu('', '');

// 시세현황 더미 데이터 (추후 apiGet('/api/v1/distribution/price') 로 교체)
$prices = [
    ['name' => '사과(후지)', 'unit' => '10kg',  'price' => '28,000', 'change' => 'up'],
    ['name' => '배(신고)',   'unit' => '15kg',  'price' => '42,000', 'change' => 'same'],
    ['name' => '딸기',       'unit' => '2kg',   'price' => '18,500', 'change' => 'down'],
    ['name' => '감자',       'unit' => '20kg',  'price' => '22,000', 'change' => 'up'],
    ['name' => '양파',       'unit' => '20kg',  'price' => '15,000', 'change' => 'same'],
    ['name' => '토마토',     'unit' => '10kg',  'price' => '25,000', 'change' => 'up'],
];

// 공지사항 더미 데이터 (추후 apiGet('/api/v1/support/notice?limit=5') 로 교체)
$notices = [
    ['id' => 5, 'title' => '2026년 하절기 경매시간 변경 안내',       'date' => '2026-05-28'],
    ['id' => 4, 'title' => '도매시장 이용자 대상 위생교육 실시 안내', 'date' => '2026-05-20'],
    ['id' => 3, 'title' => '대전청과(주) 신규 중도매인 모집 공고',   'date' => '2026-05-12'],
    ['id' => 2, 'title' => '2026년 김장나눔 행사 참가자 모집',        'date' => '2026-04-30'],
    ['id' => 1, 'title' => '홈페이지 개편 및 서비스 오픈 안내',       'date' => '2026-04-15'],
];

$isHome = true;
require_once __DIR__ . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/main.css">

<!-- ===================== 1. 메인 비주얼 슬라이더 ===================== -->
<section class="home-hero" aria-label="메인 비주얼">
    <div class="hero-slider">
        <div class="hero-track" id="heroTrack">

            <div class="hero-slide slide-01">
                <div class="slide-content inner">
                    <p class="slide-tag">대전 최대 농수산물 도매시장</p>
                    <h2 class="slide-title">신선한 품질<br>공정한 거래</h2>
                    <a href="<?= BASE_PATH ?>/company/greeting.php" class="slide-btn">회사소개 보기</a>
                </div>
            </div>

            <div class="hero-slide slide-02">
                <div class="slide-content inner">
                    <p class="slide-tag">투명한 가격 결정 시스템</p>
                    <h2 class="slide-title">실시간 경매현황<br>바로 확인하세요</h2>
                    <a href="<?= BASE_PATH ?>/distribution/auction-live.php" class="slide-btn">경매 현황 보기</a>
                </div>
            </div>

            <div class="hero-slide slide-03">
                <div class="slide-content inner">
                    <p class="slide-tag">나눔과 봉사의 정신</p>
                    <h2 class="slide-title">지역사회와 함께<br>나누는 따뜻한 마음</h2>
                    <a href="<?= BASE_PATH ?>/social/volunteer.php" class="slide-btn">사회공헌 활동 보기</a>
                </div>
            </div>

        </div>

        <button class="hero-arrow hero-prev" id="heroPrev" aria-label="이전 슬라이드">&#10094;</button>
        <button class="hero-arrow hero-next" id="heroNext" aria-label="다음 슬라이드">&#10095;</button>

        <div class="hero-dots" id="heroDots">
            <button class="dot active" data-index="0" aria-label="슬라이드 1"></button>
            <button class="dot"        data-index="1" aria-label="슬라이드 2"></button>
            <button class="dot"        data-index="2" aria-label="슬라이드 3"></button>
        </div>
    </div>
</section>

<div class="home-middle">
<!-- ===================== 2. 빠른링크 ===================== -->
<section class="home-quick" aria-label="빠른링크">
    <div class="inner">
        <ul class="home-quick-list">
            <li>
                <a href="<?= BASE_PATH ?>/distribution/auction-live.php" class="quick-item">
                    <span class="quick-item-icon" aria-hidden="true">
                        <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="18" cy="18" r="6"    fill="white" opacity=".9"/>
                            <circle cx="18" cy="18" r="11.5" stroke="white" stroke-width="1.5" opacity=".5"/>
                            <circle cx="18" cy="18" r="16.5" stroke="white" stroke-width="1.5" opacity=".25"/>
                        </svg>
                    </span>
                    <span class="quick-item-text">
                        <strong>실시간경매현황</strong>
                        <span>Live 경매 진행 상황 조회</span>
                    </span>
                    <span class="quick-item-arrow" aria-hidden="true">&#8250;</span>
                </a>
            </li>
            <li>
                <a href="<?= BASE_PATH ?>/distribution/e-invoice.php" class="quick-item">
                    <span class="quick-item-icon" aria-hidden="true">
                        <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="8" y="4" width="20" height="28" rx="2" stroke="white" stroke-width="1.5"/>
                            <line x1="13" y1="13" x2="23" y2="13" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                            <line x1="13" y1="18" x2="23" y2="18" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                            <line x1="13" y1="23" x2="19" y2="23" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="quick-item-text">
                        <strong>전자송품장</strong>
                        <span>온라인 출하 신청 및 조회</span>
                    </span>
                    <span class="quick-item-arrow" aria-hidden="true">&#8250;</span>
                </a>
            </li>
            <li>
                <a href="<?= BASE_PATH ?>/distribution/online-market.php" class="quick-item">
                    <span class="quick-item-icon" aria-hidden="true">
                        <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 8h28l-4 14H8L4 8z" stroke="white" stroke-width="1.5" stroke-linejoin="round"/>
                            <circle cx="13" cy="29" r="2.5" stroke="white" stroke-width="1.5"/>
                            <circle cx="23" cy="29" r="2.5" stroke="white" stroke-width="1.5"/>
                            <path d="M2 5h3l2 3" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="quick-item-text">
                        <strong>온라인도매시장</strong>
                        <span>비대면 농산물 도매 거래</span>
                    </span>
                    <span class="quick-item-arrow" aria-hidden="true">&#8250;</span>
                </a>
            </li>
        </ul>
    </div>
</section>

<!-- ===================== 3. 시세현황 + 공지사항 ===================== -->
<section class="home-info">
    <div class="inner home-info-grid">

        <!-- 시세현황 -->
        <div class="home-block home-price-block">
            <div class="home-block-head">
                <h2>시세현황</h2>
                <a href="<?= BASE_PATH ?>/distribution/price.php" class="home-more">더보기</a>
            </div>
            <p class="price-ref-date">기준일: <?= date('Y-m-d') ?></p>
            <div class="price-table-wrap">
                <table class="price-table">
                    <thead>
                        <tr>
                            <th>품목</th>
                            <th>규격</th>
                            <th>시세(원)</th>
                            <th>등락</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prices as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['unit']) ?></td>
                            <td class="td-price"><?= htmlspecialchars($p['price']) ?></td>
                            <td class="td-change">
                                <?php if ($p['change'] === 'up'): ?>
                                    <span class="chg-up">&#9650;</span>
                                <?php elseif ($p['change'] === 'down'): ?>
                                    <span class="chg-down">&#9660;</span>
                                <?php else: ?>
                                    <span class="chg-same">&#8212;</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 공지사항 -->
        <div class="home-block home-notice-block">
            <div class="home-block-head">
                <h2>공지사항</h2>
                <a href="<?= BASE_PATH ?>/support/notice.php" class="home-more">더보기</a>
            </div>
            <ul class="home-notice-list">
                <?php foreach ($notices as $n): ?>
                <li>
                    <a href="<?= BASE_PATH ?>/support/notice-view.php?id=<?= (int)$n['id'] ?>">
                        <span class="notice-tit"><?= htmlspecialchars($n['title']) ?></span>
                        <span class="notice-dt"><?= htmlspecialchars($n['date']) ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>
</section>
</div>

<!-- ===================== 4. 사회공헌 활동 ===================== -->
<section class="home-social">
    <div class="inner">
        <div class="home-social-head">
            <h2>사회공헌 활동</h2>
            <p>대전청과(주)는 지역사회와 함께 따뜻한 나눔을 실천합니다</p>
        </div>
        <div class="social-grid">
            <a href="<?= BASE_PATH ?>/social/volunteer.php" class="social-card sc-green">
                <div class="sc-icon"><span>봉</span></div>
                <h3>곰두리봉사단</h3>
                <p>임직원이 함께하는<br>정기 봉사활동</p>
            </a>
            <a href="<?= BASE_PATH ?>/social/naanum.php" class="social-card sc-blue">
                <div class="sc-icon"><span>나</span></div>
                <h3>나눔에날후원</h3>
                <p>소외계층 및 복지시설<br>후원 활동</p>
            </a>
            <a href="<?= BASE_PATH ?>/social/fruit-of-love.php" class="social-card sc-orange">
                <div class="sc-icon"><span>열</span></div>
                <h3>사랑에열매</h3>
                <p>신선한 농산물<br>사랑의 기부</p>
            </a>
            <a href="<?= BASE_PATH ?>/social/kimchi.php" class="social-card sc-purple">
                <div class="sc-icon"><span>김</span></div>
                <h3>김장나눔행사</h3>
                <p>매년 겨울 지역주민과<br>함께하는 김장 나눔</p>
            </a>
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
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
