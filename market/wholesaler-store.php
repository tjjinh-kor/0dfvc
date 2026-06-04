<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'wholesaler-store');
require_once dirname(__DIR__) . '/common/header.php';

/*
 * 점포 배치 데이터
 * type: fruit(과일), veg(채소), common(공용), empty(빈칸), facility(편의시설)
 */
$floor2 = [
  /* Row 1 — A01~A10 */
  ['no'=>'A01','type'=>'fruit'], ['no'=>'A02','type'=>'fruit'], ['no'=>'A03','type'=>'fruit'],
  ['no'=>'A04','type'=>'fruit'], ['no'=>'A05','type'=>'fruit'],
  ['no'=>'','type'=>'facility','label'=>'계\n단'], ['no'=>'','type'=>'facility','label'=>'엘\n리\n베\n이\n터'],
  ['no'=>'A06','type'=>'fruit'], ['no'=>'A07','type'=>'fruit'], ['no'=>'A08','type'=>'fruit'],

  /* Row 2 — 통로 */
  ['no'=>'','type'=>'common','label'=>''], ['no'=>'','type'=>'common','label'=>''],
  ['no'=>'','type'=>'common','label'=>'통 로 (중앙)'],
  ['no'=>'','type'=>'common','label'=>''], ['no'=>'','type'=>'common','label'=>''],
  ['no'=>'','type'=>'common','label'=>''], ['no'=>'','type'=>'common','label'=>''],
  ['no'=>'','type'=>'common','label'=>''], ['no'=>'','type'=>'common','label'=>''],
  ['no'=>'','type'=>'common','label'=>''],

  /* Row 3 — B01~B06 */
  ['no'=>'B01','type'=>'veg'], ['no'=>'B02','type'=>'veg'], ['no'=>'B03','type'=>'veg'],
  ['no'=>'B04','type'=>'veg'],
  ['no'=>'','type'=>'facility','label'=>'화\n장\n실'],
  ['no'=>'','type'=>'facility','label'=>''],
  ['no'=>'','type'=>'facility','label'=>'고\n객\n센\n터'],
  ['no'=>'B05','type'=>'veg'], ['no'=>'B06','type'=>'veg'],
  ['no'=>'','type'=>'empty'],

  /* Row 4 — 하역·반입구 */
  ['no'=>'','type'=>'empty'], ['no'=>'','type'=>'empty'],
  ['no'=>'','type'=>'facility','label'=>'하역 / 반입구'],
  ['no'=>'','type'=>'empty'], ['no'=>'','type'=>'empty'],
  ['no'=>'','type'=>'empty'], ['no'=>'','type'=>'empty'],
  ['no'=>'','type'=>'empty'], ['no'=>'','type'=>'empty'], ['no'=>'','type'=>'empty'],
];
?>
<link rel="stylesheet" href="/assets/css/market.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">중도매인점포</h2>

    <p class="store-intro">
      대전청과(주) 중도매인 점포는 2층에 위치하며, 과일·채소 각 구역으로 구분 운영됩니다.
      아래 배치도는 안내용 도면이며 실제 점포 위치와 일부 다를 수 있습니다.
    </p>

    <!-- 범례 -->
    <div class="map-legend">
      <div class="legend-item"><div class="legend-dot ld-fruit"></div>과일 구역 (A01~A08)</div>
      <div class="legend-item"><div class="legend-dot ld-veg"></div>채소 구역 (B01~B06)</div>
      <div class="legend-item"><div class="legend-dot ld-facility"></div>공용시설 (계단·엘리베이터·화장실 등)</div>
    </div>

    <!-- 2층 배치도 -->
    <div class="floor-label">2층 점포 배치도</div>
    <div class="store-map-wrap">
      <div class="store-map">
        <?php foreach ($floor2 as $cell): ?>
          <?php
            $typeMap = [
              'fruit'    => 'cell-fruit',
              'veg'      => 'cell-veg',
              'common'   => 'cell-common',
              'facility' => 'cell-facility',
              'empty'    => 'cell-empty',
            ];
            $cls  = $typeMap[$cell['type']] ?? 'cell-empty';
            $text = !empty($cell['no']) ? htmlspecialchars($cell['no'])
                  : htmlspecialchars($cell['label'] ?? '');
          ?>
          <div class="store-cell <?= $cls ?>"
               <?= !empty($cell['no']) ? 'title="' . htmlspecialchars($cell['no']) . '"' : '' ?>>
            <?= nl2br($text) ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- 점포 현황 요약 -->
    <div class="floor-label">점포 현황</div>
    <div style="overflow-x:auto">
      <table class="store-info-table">
        <thead>
          <tr>
            <th>구역</th>
            <th>점포 번호</th>
            <th>점포 수</th>
            <th>위치</th>
            <th>취급 품목</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong style="color:#1b5e20">과일 구역</strong></td>
            <td>A01 ~ A08</td>
            <td>8개</td>
            <td>2층 북측</td>
            <td>사과, 배, 감귤, 포도, 수입과일 등</td>
          </tr>
          <tr>
            <td><strong style="color:#0d47a1">채소 구역</strong></td>
            <td>B01 ~ B06</td>
            <td>6개</td>
            <td>2층 남측</td>
            <td>배추, 무, 대파, 고추, 마늘, 엽채류 등</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="2" style="font-weight:700">합 계</td>
            <td style="font-weight:700; color:var(--clr-primary)">14개</td>
            <td colspan="2" style="color:var(--clr-text-sub); font-size:12.5px">점포 임차 문의: 042-610-3400 (경영지원팀)</td>
          </tr>
        </tfoot>
      </table>
    </div>

  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
