<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'auction-time');
require_once dirname(__DIR__) . '/common/header.php';

?>
<link rel="stylesheet" href="/assets/css/market.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">경매시간</h2>

    <div class="auction-wrap">

      <!-- 주의사항 -->
      <div class="notice-box">
        <div class="notice-box-title">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#795548" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          경매 시간 안내
        </div>
        <ul>
          <li>과일 경매는 <strong>새벽 04:30</strong>부터 시작됩니다.</li>
          <li>채소 경매는 <strong>밤 00:30</strong>부터 시작됩니다.</li>
          <li>위 일정은 기준 시간이며, 반입 물량·기상·시장 상황에 따라 변동될 수 있습니다.</li>
          <li>농산물은 경매 시작 <strong>1시간 전</strong>까지 반입을 완료해 주시기 바랍니다.</li>
          <li>공휴일에도 연중무휴 경매가 진행됩니다. (일요일은 휴무)</li>
          <li>경매 일정 변경 시 공지사항 및 문자(SMS)로 사전 안내합니다.</li>
        </ul>
      </div>

      <!-- 문의 박스 -->
      <div class="contact-cta">
        <div class="contact-cta-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.23h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.81a16 16 0 0 0 6.29 6.29l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
        </div>
        <div class="contact-cta-text">
          <p class="contact-cta-title">경매 시간 관련 문의</p>
          <p class="contact-cta-sub">경매운영팀에 연락해 주세요.</p>
        </div>
        <a href="tel:042-622-7750" class="contact-cta-btn">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.23h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.81a16 16 0 0 0 6.29 6.29l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          042-622-7750
        </a>
      </div>

    </div><!-- /.auction-wrap -->

  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
