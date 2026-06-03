<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'store');
require_once dirname(__DIR__) . '/common/header.php';

$floors = [
    [
        'label'   => 'B1층',
        'name'    => '지하 1층',
        'icon'    => 'parking',
        'color'   => '#607d8b',
        'summary' => '주차장',
        'areas'   => [
            ['zone' => '주차구역', 'desc' => '승용차 약 200대 동시 수용 가능한 지하 주차장'],
            ['zone' => '하역장',   'desc' => '새벽 경매 후 물량 이동을 위한 화물 하역 전용 통로'],
        ],
    ],
    [
        'label'   => '1F',
        'name'    => '지상 1층',
        'icon'    => 'auction',
        'color'   => '#1a5c2a',
        'summary' => '청과 경매장 · 산지유통인 구역',
        'areas'   => [
            ['zone' => '청과 경매장',    'desc' => '약 3,000㎡ 규모의 주 경매 공간으로 매일 새벽 2시 경매 진행'],
            ['zone' => '인도장',         'desc' => '경매 낙찰 물량을 중도매인에게 인도하는 공간'],
            ['zone' => '산지유통인 사무실', 'desc' => '전국 산지 농가 및 유통인 전용 업무 공간 (약 20개 룸)'],
            ['zone' => '고객 안내센터',  'desc' => '방문 고객 안내 및 분실물 보관'],
        ],
    ],
    [
        'label'   => '2F',
        'name'    => '지상 2층',
        'icon'    => 'store',
        'color'   => '#2e7d32',
        'summary' => '중도매인 점포',
        'areas'   => [
            ['zone' => '중도매인 점포',  'desc' => '100개 점포 운영 — 과일·채소 소매 및 소도매 거래'],
            ['zone' => '냉장 보관실',    'desc' => '점포별 전용 냉장 창고 (온도 0~5℃ 유지)'],
            ['zone' => '공용 편의구역',  'desc' => '구매자 대기공간 및 간이 휴게 시설'],
        ],
    ],
    [
        'label'   => '3F',
        'name'    => '지상 3층',
        'icon'    => 'office',
        'color'   => '#388e3c',
        'summary' => '관리동 · 편의시설',
        'areas'   => [
            ['zone' => '본사 사무실',  'desc' => '대전청과(주) 본사 — 경영지원, 영업, 경매사업 부서'],
            ['zone' => '대회의실',     'desc' => '약 50석 규모의 대회의실 (외부 대관 가능)'],
            ['zone' => '소회의실',     'desc' => '6인용 소회의실 2개 운영'],
            ['zone' => '직원 식당',    'desc' => '임직원 및 협력업체 직원 이용 가능 (평일 운영)'],
            ['zone' => '직원 휴게실',  'desc' => '복지 휴게 공간 — 커피머신, 안마의자 등'],
        ],
    ],
];
?>

<style>
.floor-nav {
  display: flex;
  gap: 8px;
  margin-bottom: 28px;
  flex-wrap: wrap;
}
.floor-nav-btn {
  padding: 8px 22px;
  font-size: 14px;
  font-weight: 700;
  border: 2px solid var(--clr-border);
  border-radius: 4px;
  background: #fff;
  color: var(--clr-text-sub);
  cursor: pointer;
  transition: all var(--ease);
  font-family: inherit;
}
.floor-nav-btn:hover { border-color: var(--clr-primary); color: var(--clr-primary); }
.floor-nav-btn.is-active {
  background: var(--clr-primary);
  border-color: var(--clr-primary);
  color: #fff;
}

.floor-panel { display: none; }
.floor-panel.is-active { display: block; }

.floor-header {
  display: flex;
  align-items: center;
  gap: 20px;
  padding: 20px 24px;
  border-radius: var(--radius);
  margin-bottom: 20px;
  color: #fff;
}
.floor-badge {
  font-size: 28px;
  font-weight: 900;
  min-width: 60px;
  text-align: center;
  opacity: .95;
}
.floor-header-text {}
.floor-name {
  font-size: 18px;
  font-weight: 700;
  margin-bottom: 4px;
}
.floor-summary { font-size: 14px; opacity: .85; }

.floor-areas { display: flex; flex-direction: column; gap: 10px; }
.floor-area {
  display: flex;
  gap: 16px;
  align-items: flex-start;
  padding: 14px 18px;
  background: #f8fdf8;
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
}
.floor-area-zone {
  flex-shrink: 0;
  min-width: 130px;
  font-size: 14px;
  font-weight: 700;
  color: var(--clr-primary);
}
.floor-area-desc {
  font-size: 14px;
  color: #555;
  line-height: 1.6;
}
@media (max-width: 600px) {
  .floor-area { flex-direction: column; gap: 6px; }
  .floor-area-zone { min-width: auto; }
  .floor-badge { font-size: 22px; min-width: 48px; }
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">매장구성</h2>

    <!-- 층 탭 버튼 -->
    <div class="floor-nav">
      <?php foreach ($floors as $i => $fl): ?>
      <button class="floor-nav-btn<?= $i === 1 ? ' is-active' : '' ?>"
              data-target="floor-<?= $i ?>">
        <?= htmlspecialchars($fl['label']) ?>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- 층별 패널 -->
    <?php foreach ($floors as $i => $fl): ?>
    <div class="floor-panel<?= $i === 1 ? ' is-active' : '' ?>" id="floor-<?= $i ?>">

      <div class="floor-header" style="background-color:<?= htmlspecialchars($fl['color']) ?>;">
        <div class="floor-badge"><?= htmlspecialchars($fl['label']) ?></div>
        <div class="floor-header-text">
          <div class="floor-name"><?= htmlspecialchars($fl['name']) ?></div>
          <div class="floor-summary"><?= htmlspecialchars($fl['summary']) ?></div>
        </div>
      </div>

      <div class="floor-areas">
        <?php foreach ($fl['areas'] as $area): ?>
        <div class="floor-area">
          <div class="floor-area-zone"><?= htmlspecialchars($area['zone']) ?></div>
          <div class="floor-area-desc"><?= htmlspecialchars($area['desc']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>

    </div>
    <?php endforeach; ?>

  </div>
</div>

<script>
(function () {
  var navBtns = document.querySelectorAll('.floor-nav-btn');
  var panels  = document.querySelectorAll('.floor-panel');

  navBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      navBtns.forEach(function (b) { b.classList.remove('is-active'); });
      panels.forEach(function (p) { p.classList.remove('is-active'); });
      btn.classList.add('is-active');
      document.getElementById(btn.dataset.target).classList.add('is-active');
    });
  });
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
