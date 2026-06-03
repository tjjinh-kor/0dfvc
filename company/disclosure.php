<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'disclosure');
require_once dirname(__DIR__) . '/common/header.php';

/* 공시 데이터 — 실제 운영 시 DB 또는 파일 목록으로 교체 */
$disclosures = [
    [
        'category' => '사업보고서',
        'title'    => '2023년도 사업보고서',
        'date'     => '2024-03-31',
        'file'     => '2023_annual_report.pdf',
        'size'     => '2.4MB',
    ],
    [
        'category' => '재무제표',
        'title'    => '2023년도 감사보고서 (재무제표 포함)',
        'date'     => '2024-03-15',
        'file'     => '2023_audit_report.pdf',
        'size'     => '1.8MB',
    ],
    [
        'category' => '재무제표',
        'title'    => '2022년도 감사보고서 (재무제표 포함)',
        'date'     => '2023-03-20',
        'file'     => '2022_audit_report.pdf',
        'size'     => '1.7MB',
    ],
    [
        'category' => '임원 현황',
        'title'    => '2023년도 임원 보수 지급 현황',
        'date'     => '2024-03-31',
        'file'     => '2023_exec_pay.pdf',
        'size'     => '0.3MB',
    ],
    [
        'category' => '주주 현황',
        'title'    => '2023년도 주주 현황 공시',
        'date'     => '2024-03-31',
        'file'     => '2023_shareholders.pdf',
        'size'     => '0.5MB',
    ],
    [
        'category' => '임원 현황',
        'title'    => '2022년도 임원 보수 지급 현황',
        'date'     => '2023-03-20',
        'file'     => '2022_exec_pay.pdf',
        'size'     => '0.3MB',
    ],
];
?>

<style>
.disclosure-filter {
  display: flex;
  gap: 8px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}
.filter-btn {
  padding: 6px 16px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid var(--clr-border);
  border-radius: 20px;
  background: #fff;
  color: var(--clr-text-sub);
  cursor: pointer;
  transition: all var(--ease);
  font-family: inherit;
}
.filter-btn:hover,
.filter-btn.is-active {
  background: var(--clr-primary);
  color: #fff;
  border-color: var(--clr-primary);
}
.tbl-disclosure { width: 100%; border-collapse: collapse; }
.tbl-disclosure th {
  background: var(--clr-primary);
  color: #fff;
  border: 1px solid var(--clr-primary-dk);
  padding: 11px 14px;
  font-size: 13.5px;
  font-weight: 600;
  text-align: center;
  white-space: nowrap;
}
.tbl-disclosure td {
  border: 1px solid var(--clr-border);
  padding: 11px 14px;
  font-size: 13.5px;
  vertical-align: middle;
}
.tbl-disclosure tbody tr:hover td { background: #f9fcf9; }
.tbl-disclosure td:first-child { text-align: center; }
.tbl-disclosure td:nth-child(3) { text-align: center; color: var(--clr-text-sub); font-size: 13px; }
.tbl-disclosure td:last-child { text-align: center; }
.category-badge {
  display: inline-block;
  padding: 3px 10px;
  font-size: 12px;
  font-weight: 600;
  border-radius: 12px;
  background: var(--clr-primary-lt);
  color: var(--clr-primary);
  white-space: nowrap;
}
.btn-download {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 6px 14px;
  font-size: 12.5px;
  font-weight: 600;
  color: var(--clr-primary);
  border: 1px solid var(--clr-primary);
  border-radius: var(--radius);
  background: #fff;
  cursor: pointer;
  text-decoration: none;
  transition: all var(--ease);
  font-family: inherit;
  white-space: nowrap;
}
.btn-download:hover {
  background: var(--clr-primary);
  color: #fff;
}
.tbl-notice {
  margin-top: 16px;
  font-size: 13px;
  color: var(--clr-text-sub);
  line-height: 1.8;
}
@media (max-width: 600px) {
  .tbl-disclosure { font-size: 12px; }
  .tbl-disclosure th,
  .tbl-disclosure td { padding: 8px 8px; }
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">경영공시</h2>

    <div class="disclosure-filter">
      <button class="filter-btn is-active" data-filter="all">전체</button>
      <button class="filter-btn" data-filter="사업보고서">사업보고서</button>
      <button class="filter-btn" data-filter="재무제표">재무제표</button>
      <button class="filter-btn" data-filter="임원 현황">임원 현황</button>
      <button class="filter-btn" data-filter="주주 현황">주주 현황</button>
    </div>

    <div style="overflow-x:auto;">
      <table class="tbl-disclosure">
        <thead>
          <tr>
            <th style="width:120px;">구분</th>
            <th>공시 제목</th>
            <th style="width:120px;">공시일자</th>
            <th style="width:110px;">파일</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($disclosures as $row): ?>
          <tr data-category="<?= htmlspecialchars($row['category']) ?>">
            <td><span class="category-badge"><?= htmlspecialchars($row['category']) ?></span></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td>
              <a href="/assets/files/disclosure/<?= htmlspecialchars($row['file']) ?>"
                 class="btn-download"
                 download>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                  <polyline points="7 10 12 15 17 10"/>
                  <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <?= htmlspecialchars($row['size']) ?>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <p class="tbl-notice">
      ※ 공시 자료는 관련 법령 및 회사 내규에 따라 공개됩니다.<br>
      ※ 파일 다운로드 문의: 042-610-3400 (경영지원팀)
    </p>

  </div>
</div>

<script>
(function () {
  const btns = document.querySelectorAll('.filter-btn');
  const rows = document.querySelectorAll('.tbl-disclosure tbody tr');
  btns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      btns.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      var filter = btn.dataset.filter;
      rows.forEach(function (row) {
        row.style.display = (filter === 'all' || row.dataset.category === filter) ? '' : 'none';
      });
    });
  });
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
