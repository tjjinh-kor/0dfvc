<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'auction-time');
require_once dirname(__DIR__) . '/common/header.php';

$schedule = [
  [
    'category' => '과일',
    'color'    => '#1b5e20',
    'bg'       => '#e8f5e9',
    'items'    => '사과, 배, 감귤, 포도, 복숭아, 자두, 딸기, 수박, 참외 등',
    'weekday'  => '새벽 02:00',
    'saturday' => '새벽 03:00',
    'sunday'   => '새벽 03:00',
    'note'     => '반입 마감: 경매 시작 1시간 전',
  ],
  [
    'category' => '채소',
    'color'    => '#0d47a1',
    'bg'       => '#e3f2fd',
    'items'    => '배추, 무, 대파, 시금치, 상추, 오이, 고추, 호박, 가지, 양파 등',
    'weekday'  => '새벽 03:00',
    'saturday' => '새벽 04:00',
    'sunday'   => '새벽 04:00',
    'note'     => '반입 마감: 경매 시작 1시간 전',
  ],
  [
    'category' => '기타',
    'color'    => '#e65100',
    'bg'       => '#fff3e0',
    'items'    => '마늘, 생강, 고추(건고추), 버섯류, 서류(감자·고구마) 등',
    'weekday'  => '새벽 04:00',
    'saturday' => '새벽 04:30',
    'sunday'   => '새벽 04:30',
    'note'     => '물량에 따라 일정 변동 가능',
  ],
];
?>
<link rel="stylesheet" href="/assets/css/market.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">경매시간</h2>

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
        <li>위 일정은 기준 시간이며, 반입 물량·기상·시장 상황에 따라 변동될 수 있습니다.</li>
        <li>농산물은 경매 시작 <strong>1시간 전</strong>까지 반입을 완료해 주시기 바랍니다.</li>
        <li>공휴일에도 연중무휴 경매가 진행됩니다. (명절 당일 일부 품목 휴장 가능)</li>
        <li>경매 일정 변경 시 공지사항 및 문자(SMS)로 사전 안내합니다.</li>
      </ul>
    </div>

    <!-- 품목별 경매시간 카드 -->
    <div class="schedule-cards">
      <?php foreach ($schedule as $s): ?>
      <div class="schedule-card">
        <div class="schedule-card-head" style="background:<?= $s['color'] ?>">
          <span class="schedule-cat-badge"><?= htmlspecialchars($s['category']) ?></span>
          <?= htmlspecialchars($s['category']) ?> 경매
        </div>
        <div class="schedule-items">
          <strong>주요 품목</strong><?= htmlspecialchars($s['items']) ?>
        </div>
        <div class="schedule-card-body">
          <div class="schedule-times">
            <div class="time-cell">
              <div class="time-day">월~금 (평일)</div>
              <div class="time-val" style="color:<?= $s['color'] ?>"><?= htmlspecialchars($s['weekday']) ?></div>
              <div class="time-sub">부터</div>
            </div>
            <div class="time-cell">
              <div class="time-day">토요일</div>
              <div class="time-val" style="color:<?= $s['color'] ?>"><?= htmlspecialchars($s['saturday']) ?></div>
              <div class="time-sub">부터</div>
            </div>
            <div class="time-cell">
              <div class="time-day">일·공휴일</div>
              <div class="time-val" style="color:<?= $s['color'] ?>"><?= htmlspecialchars($s['sunday']) ?></div>
              <div class="time-sub">부터</div>
            </div>
          </div>
        </div>
        <div class="schedule-note">※ <?= htmlspecialchars($s['note']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- 연락처 -->
    <div class="contact-bar">
      <div class="contact-bar-text">
        경매 시간 관련 문의
        <span>경매운영팀에 연락해 주세요.</span>
      </div>
      <a href="tel:042-610-3400">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.23h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.81a16 16 0 0 0 6.29 6.29l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
        </svg>
        042-610-3400
      </a>
    </div>

  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
