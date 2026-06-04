<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'disclosure');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/company.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">경영공시</h2>

    <!-- 법적 근거 -->
    <div class="disclosure-legal">
      농수산물 유통 및 가격안정에 관한 법률 제35조의 2, 동법 시행규칙 제34조의 2, 4호에 의거
      당사의 주주, 임원, 직전 사업연도 재무제표 현황을 공시합니다.
    </div>

    <!-- 필터 버튼 -->
    <div class="disclosure-filter">
      <button class="filter-btn is-active" data-filter="all">전체</button>
      <button class="filter-btn" data-filter="사업보고서">사업보고서</button>
      <button class="filter-btn" data-filter="재무제표">재무제표</button>
      <button class="filter-btn" data-filter="임원 현황">임원현황</button>
      <button class="filter-btn" data-filter="주주 현황">주주현황</button>
    </div>

    <!-- ① 주주현황 -->
    <div class="disclosure-section" data-section="주주 현황">
      <h3 class="disclosure-section-title">
        주주현황
        <span class="disclosure-section-date">기준일: 2025.12.31</span>
      </h3>
      <div style="overflow-x:auto;">
        <table class="tbl-fin">
          <thead>
            <tr>
              <th style="text-align:left; min-width:90px;">주주명</th>
              <th style="min-width:110px;">주식수 (주)</th>
              <th style="min-width:160px;">금액 (원)</th>
              <th style="min-width:80px;">지분율</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>송인석</td><td class="td-num">285,755</td><td class="td-num">1,428,775,000</td><td class="td-pct">25.07%</td></tr>
            <tr><td>송인호</td><td class="td-num">108,565</td><td class="td-num">542,825,000</td><td class="td-pct">9.52%</td></tr>
            <tr><td>박준영</td><td class="td-num">74,574</td><td class="td-num">372,870,000</td><td class="td-pct">6.54%</td></tr>
            <tr><td>송민섭</td><td class="td-num">60,600</td><td class="td-num">303,000,000</td><td class="td-pct">5.32%</td></tr>
            <tr><td>남용자</td><td class="td-num">56,515</td><td class="td-num">282,575,000</td><td class="td-pct">4.96%</td></tr>
            <tr><td>박희철</td><td class="td-num">53,383</td><td class="td-num">266,915,000</td><td class="td-pct">4.68%</td></tr>
            <tr><td>송인정</td><td class="td-num">53,288</td><td class="td-num">266,440,000</td><td class="td-pct">4.67%</td></tr>
            <tr><td>송채연</td><td class="td-num">49,200</td><td class="td-num">246,000,000</td><td class="td-pct">4.32%</td></tr>
            <tr><td>남보현</td><td class="td-num">48,957</td><td class="td-num">244,785,000</td><td class="td-pct">4.29%</td></tr>
            <tr><td>조은미</td><td class="td-num">43,844</td><td class="td-num">219,220,000</td><td class="td-pct">3.85%</td></tr>
            <tr><td>박정미</td><td class="td-num">43,043</td><td class="td-num">215,215,000</td><td class="td-pct">3.78%</td></tr>
            <tr><td>양종례</td><td class="td-num">37,072</td><td class="td-num">185,360,000</td><td class="td-pct">3.25%</td></tr>
            <tr><td>백경희</td><td class="td-num">34,200</td><td class="td-num">171,000,000</td><td class="td-pct">3.00%</td></tr>
            <tr><td>남태욱</td><td class="td-num">32,444</td><td class="td-num">162,220,000</td><td class="td-pct">2.85%</td></tr>
            <tr><td>남정인</td><td class="td-num">29,330</td><td class="td-num">146,650,000</td><td class="td-pct">2.57%</td></tr>
            <tr><td>남지은</td><td class="td-num">29,330</td><td class="td-num">146,650,000</td><td class="td-pct">2.57%</td></tr>
            <tr><td>이한웅</td><td class="td-num">28,500</td><td class="td-num">142,500,000</td><td class="td-pct">2.50%</td></tr>
            <tr><td class="td-sub">기타</td><td class="td-num td-sub">71,400</td><td class="td-num td-sub">357,000,000</td><td class="td-pct td-sub">6.26%</td></tr>
            <tr class="tr-total"><td>계</td><td class="td-num">1,140,000</td><td class="td-num">5,700,000,000</td><td class="td-pct">100.00%</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ② 임원현황 -->
    <div class="disclosure-section" data-section="임원 현황">
      <h3 class="disclosure-section-title">임원현황</h3>
      <div style="overflow-x:auto;">
        <table class="tbl-fin">
          <thead>
            <tr>
              <th>직위</th>
              <th>성명</th>
              <th>임기만료일</th>
            </tr>
          </thead>
          <tbody>
            <tr><td class="td-center">대표이사</td><td class="td-center">송인석</td><td class="td-center">2025.04.10</td></tr>
            <tr><td class="td-center">이사</td><td class="td-center">송인호</td><td class="td-center">2025.04.10</td></tr>
            <tr><td class="td-center">이사</td><td class="td-center">이한웅</td><td class="td-center">2025.04.10</td></tr>
            <tr><td class="td-center">감사</td><td class="td-center">강신성</td><td class="td-center">2025.04.10</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ③ 재무제표 -->
    <div class="disclosure-section" data-section="재무제표">
      <h3 class="disclosure-section-title">
        재무제표
        <span class="disclosure-section-date">단위: 백만원 | 2025년</span>
      </h3>
      <div class="fin-tables-grid">

        <!-- 요약재무상태표 -->
        <div>
          <p class="fin-sub-title">요약재무상태표</p>
          <table class="tbl-fin">
            <thead>
              <tr>
                <th style="text-align:left;">항목</th>
                <th style="min-width:120px;">금액 (백만원)</th>
              </tr>
            </thead>
            <tbody>
              <tr class="tr-category"><td colspan="2">자산</td></tr>
              <tr><td class="td-indent">유동자산</td><td class="td-num">19,439</td></tr>
              <tr><td class="td-indent">비유동자산</td><td class="td-num">4,311</td></tr>
              <tr class="tr-subtotal"><td>자산총계</td><td class="td-num">23,750</td></tr>
              <tr class="tr-category"><td colspan="2">부채</td></tr>
              <tr><td class="td-indent">유동부채</td><td class="td-num">2,187</td></tr>
              <tr><td class="td-indent">비유동부채</td><td class="td-num">4,011</td></tr>
              <tr class="tr-subtotal"><td>부채총계</td><td class="td-num">6,198</td></tr>
              <tr class="tr-category"><td colspan="2">자본</td></tr>
              <tr><td class="td-indent">자본금</td><td class="td-num">5,700</td></tr>
              <tr><td class="td-indent">이익잉여금</td><td class="td-num">11,852</td></tr>
              <tr class="tr-subtotal"><td>자본총계</td><td class="td-num">17,552</td></tr>
              <tr class="tr-total"><td>부채및자본총계</td><td class="td-num">23,750</td></tr>
            </tbody>
          </table>
        </div>

        <!-- 요약손익계산서 -->
        <div>
          <p class="fin-sub-title">요약손익계산서</p>
          <table class="tbl-fin">
            <thead>
              <tr>
                <th style="text-align:left;">항목</th>
                <th style="min-width:120px;">금액 (백만원)</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>매출액</td><td class="td-num">11,596</td></tr>
              <tr><td>매출원가</td><td class="td-num">-</td></tr>
              <tr class="tr-subtotal"><td>매출총이익</td><td class="td-num">11,596</td></tr>
              <tr><td>판매비와관리비</td><td class="td-num">9,914</td></tr>
              <tr class="tr-subtotal"><td>영업손익</td><td class="td-num">1,682</td></tr>
              <tr><td>영업외수익</td><td class="td-num">255</td></tr>
              <tr><td>영업외비용</td><td class="td-num">145</td></tr>
              <tr><td>법인세차감전이익</td><td class="td-num">1,791</td></tr>
              <tr><td>법인세비용</td><td class="td-num">491</td></tr>
              <tr class="tr-total"><td>당기순이익</td><td class="td-num">1,301</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

    <!-- ④ 사업보고서 다운로드 -->
    <div class="disclosure-section" data-section="사업보고서">
      <h3 class="disclosure-section-title">사업보고서</h3>
      <div class="disclosure-download">
        <div class="disclosure-download-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
            <polyline points="10 9 9 9 8 9"/>
          </svg>
        </div>
        <div class="disclosure-download-text">
          <strong>2025년도 경영보고서</strong>
          <span>PDF 파일 다운로드</span>
        </div>
        <a href="/upload/notice/management_report_2025.pdf" class="btn-download" download>
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
          </svg>
          다운로드
        </a>
      </div>
    </div>

  </div>
</div>

<script>
(function () {
  const btns = document.querySelectorAll('.filter-btn');
  const sections = document.querySelectorAll('.disclosure-section');
  btns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      btns.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      var filter = btn.dataset.filter;
      sections.forEach(function (section) {
        section.style.display = (filter === 'all' || section.dataset.section === filter) ? '' : 'none';
      });
    });
  });
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
