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
<style>
.store-intro {
  margin-bottom: 20px;
  font-size: 14px;
  color: var(--clr-text-sub);
  line-height: 1.8;
}
.floor-label {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 16px;
  font-weight: 800;
  color: var(--clr-primary);
  margin-bottom: 14px;
}
.floor-label::after {
  content: '';
  flex: 1;
  height: 2px;
  background: var(--clr-primary-lt);
}
.store-map-wrap { overflow-x: auto; margin-bottom: 24px; }
.store-map {
  display: grid;
  grid-template-columns: repeat(10, minmax(60px, 1fr));
  gap: 4px;
  min-width: 640px;
}
.store-cell {
  aspect-ratio: 1 / 1.1;
  border-radius: 4px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 700;
  text-align: center;
  line-height: 1.3;
  border: 1px solid transparent;
  cursor: default;
  transition: box-shadow var(--ease);
  padding: 4px;
}
.store-cell:hover { box-shadow: 0 0 0 2px var(--clr-primary); }
.cell-fruit     { background: #e8f5e9; border-color: #a5d6a7; color: #1b5e20; }
.cell-veg       { background: #e3f2fd; border-color: #90caf9; color: #0d47a1; }
.cell-common    { background: #f5f5f5; border-color: #e0e0e0; color: #bdbdbd; font-weight: 400; font-size: 11px; }
.cell-facility  { background: #fff3e0; border-color: #ffcc80; color: #e65100; font-size: 10px; white-space: pre-line; }
.cell-empty     { background: transparent; border-color: transparent; }

.map-legend {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 24px;
}
.legend-item {
  display: flex;
  align-items: center;
  gap: 7px;
  font-size: 13px;
  color: var(--clr-text);
}
.legend-dot {
  width: 16px;
  height: 16px;
  border-radius: 3px;
  border: 1px solid;
  flex-shrink: 0;
}
.ld-fruit    { background: #e8f5e9; border-color: #a5d6a7; }
.ld-veg      { background: #e3f2fd; border-color: #90caf9; }
.ld-facility { background: #fff3e0; border-color: #ffcc80; }

.store-info-table { width: 100%; border-collapse: collapse; margin-top: 4px; }
.store-info-table th {
  background: var(--clr-primary);
  color: #fff;
  border: 1px solid var(--clr-primary-dk);
  padding: 9px 14px;
  font-size: 13px;
  text-align: center;
}
.store-info-table td {
  border: 1px solid var(--clr-border);
  padding: 9px 14px;
  font-size: 13.5px;
  text-align: center;
  vertical-align: middle;
}
.store-info-table tbody tr:hover td { background: #f9fcf9; }
</style>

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
