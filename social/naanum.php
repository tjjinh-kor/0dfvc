<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('social', 'naanum');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<link rel="stylesheet" href="/assets/css/social.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">나눔에날 후원</h2>

    <div class="tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="overview" role="tab" aria-selected="true">개요</button></li>
        <li><button class="tab-btn" data-tab="activities" role="tab" aria-selected="false">활동내역</button></li>
      </ul>

      <!-- ===== 개요 탭 ===== -->
      <div class="tab-panel is-active" data-tab="overview" role="tabpanel">

        <p class="sv-lead">
          <strong>나눔에날</strong>은 사회복지공동모금회(사랑의열매)가 주관하는 대전광역시의
          연례 나눔 캠페인입니다. 매년 11월 '나눔의 달'을 맞아 기업·시민이 함께 참여하며,
          모금된 후원금은 대전 지역 취약계층 지원에 사용됩니다.<br><br>
          대전청과(주)는 임직원 급여 일부 기부, 물품 후원, 행사 부스 운영 등을 통해
          매년 나눔에날 캠페인에 적극적으로 참여하고 있습니다.
        </p>

        <div class="sv-stats">
          <div class="sv-stat">
            <span class="sv-stat-num">2019</span>
            <span class="sv-stat-label">참여 시작</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">6<small style="font-size:.55em;font-weight:600">회</small></span>
            <span class="sv-stat-label">누적 참여</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">매년</span>
            <span class="sv-stat-label">11월 나눔의 달</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">전원</span>
            <span class="sv-stat-label">임직원 참여</span>
          </div>
        </div>

        <div class="sv-section">
          <h3 class="sv-section-title">참여 방식</h3>
          <ul class="sv-act-list">
            <li>임직원 일일 급여 기부 캠페인</li>
            <li>생필품·식료품 물품 후원</li>
            <li>나눔에날 행사 후원 부스 운영</li>
            <li>사내 모금함 설치 및 모금 활동</li>
            <li>청과물 현물 기탁</li>
            <li>지역 취약계층 가정 직접 배달</li>
          </ul>
        </div>

      </div><!-- /overview -->

      <!-- ===== 활동내역 탭 ===== -->
      <div class="tab-panel" data-tab="activities" role="tabpanel">

        <div class="yr-bar">
          <span class="yr-bar-label">연도별 보기</span>
          <div class="filter-tabs">
            <button class="filter-tab is-active yr-filter" data-year="all">전체</button>
            <button class="filter-tab yr-filter" data-year="2024">2024년</button>
            <button class="filter-tab yr-filter" data-year="2023">2023년</button>
            <button class="filter-tab yr-filter" data-year="2022">2022년</button>
          </div>
        </div>

        <div class="gallery-grid" id="naa-gallery">

          <div class="gallery-item" data-year="2024"
               data-title="나눔에날 모금 캠페인"
               data-date="2024.11.02"
               data-caption="2024년 나눔에날을 맞아 임직원 전원이 일일 급여 기부에 참여했습니다. 모금된 후원금은 대전 사랑의열매에 전달되었습니다."
               data-color="#fff3e0">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fff3e0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#e65100" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(230,81,0,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">나눔에날 모금 캠페인</p>
            <time class="gal-date">2024.11.02</time>
          </div>

          <div class="gallery-item" data-year="2024"
               data-title="임직원 급여 기부의 날"
               data-date="2024.11.16"
               data-caption="나눔의 달 11월, 전 임직원이 급여 기부에 참여했습니다. 후원금은 대전 지역 저소득 가정 지원에 사용됩니다."
               data-color="#fff3e0">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fff3e0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#e65100" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(230,81,0,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">임직원 급여 기부의 날</p>
            <time class="gal-date">2024.11.16</time>
          </div>

          <div class="gallery-item" data-year="2024"
               data-title="청과물 현물 기탁"
               data-date="2024.11.23"
               data-caption="대전 지역 복지시설 및 취약계층 가정에 신선 청과물(사과·배·감)을 현물로 기탁했습니다. 총 300박스 지원."
               data-color="#fff3e0">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fff3e0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#e65100" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(230,81,0,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">청과물 현물 기탁</p>
            <time class="gal-date">2024.11.23</time>
          </div>

          <div class="gallery-item" data-year="2023"
               data-title="나눔에날 후원 부스 운영"
               data-date="2023.11.11"
               data-caption="대전 갤러리아타임월드 앞 광장에서 진행된 나눔에날 행사에 후원 부스를 설치하고 시민 모금 캠페인에 참여했습니다."
               data-color="#fff3e0">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fff3e0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#e65100" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(230,81,0,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">나눔에날 후원 부스 운영</p>
            <time class="gal-date">2023.11.11</time>
          </div>

          <div class="gallery-item" data-year="2023"
               data-title="임직원 물품 후원"
               data-date="2023.11.25"
               data-caption="임직원들이 직접 모금한 생필품 및 식료품을 대전 지역 복지시설 5곳에 전달했습니다."
               data-color="#fff3e0">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fff3e0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#e65100" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(230,81,0,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">임직원 물품 후원</p>
            <time class="gal-date">2023.11.25</time>
          </div>

          <div class="gallery-item" data-year="2022"
               data-title="나눔에날 캠페인 참여"
               data-date="2022.11.12"
               data-caption="2022년 나눔에날 행사에 참여하여 임직원 급여 기부 및 청과물 현물 기탁을 통해 지역사회에 온기를 전했습니다."
               data-color="#fff3e0">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fff3e0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#e65100" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(230,81,0,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">나눔에날 캠페인 참여</p>
            <time class="gal-date">2022.11.12</time>
          </div>

        </div><!-- /gallery-grid -->
      </div><!-- /activities -->

    </div><!-- /tab-wrap -->
  </div><!-- /sub-content -->
</div><!-- /sub-wrap -->

<script>
(function () {
  var filters = document.querySelectorAll('.yr-filter');
  if (!filters.length) return;
  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filters.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      var yr = btn.dataset.year;
      document.querySelectorAll('#naa-gallery .gallery-item').forEach(function (item) {
        item.style.display = (yr === 'all' || item.dataset.year === yr) ? '' : 'none';
      });
    });
  });
})();
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
