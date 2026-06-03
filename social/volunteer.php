<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('social', 'volunteer');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<link rel="stylesheet" href="/assets/css/social.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">곰두리봉사단</h2>

    <div class="tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="overview" role="tab" aria-selected="true">개요</button></li>
        <li><button class="tab-btn" data-tab="activities" role="tab" aria-selected="false">활동내역</button></li>
      </ul>

      <!-- ===== 개요 탭 ===== -->
      <div class="tab-panel is-active" data-tab="overview" role="tabpanel">

        <p class="sv-lead">
          <strong>곰두리봉사단</strong>은 대전청과(주) 임직원으로 구성된 자원봉사 조직입니다.
          '곰두리'는 대전을 상징하는 순우리말로, 2018년 5월에 창단되어 지역사회와 함께
          나누고 성장한다는 뜻을 담고 있습니다. 독거노인 지원·복지시설 방문·환경정화 등
          다양한 분야에서 꾸준히 활동하며 따뜻한 지역 공동체를 만들어가고 있습니다.
        </p>

        <div class="sv-stats">
          <div class="sv-stat">
            <span class="sv-stat-num">2018</span>
            <span class="sv-stat-label">창단연도</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">50<small style="font-size:.55em;font-weight:600">+</small></span>
            <span class="sv-stat-label">봉사 회원</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">12<small style="font-size:.55em;font-weight:600">+</small></span>
            <span class="sv-stat-label">연간 활동</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">1,000<small style="font-size:.55em;font-weight:600">+</small></span>
            <span class="sv-stat-label">연간 수혜자</span>
          </div>
        </div>

        <div class="sv-section">
          <h3 class="sv-section-title">주요 활동 분야</h3>
          <ul class="sv-act-list">
            <li>독거노인 가정 방문 및 반찬 나눔</li>
            <li>지역 노인복지시설 방문 봉사</li>
            <li>대전 대청호 일대 환경정화 활동</li>
            <li>명절 소외계층 위문품 전달</li>
            <li>지역 어린이 행사 지원 봉사</li>
            <li>사랑의 집수리 봉사</li>
            <li>사랑의 헌혈 캠페인 참여</li>
            <li>장학금 지원 및 교육 기자재 후원</li>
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

        <div class="gallery-grid" id="vol-gallery">

          <div class="gallery-item" data-year="2024"
               data-title="노인복지관 방문 봉사"
               data-date="2024.09.14"
               data-caption="대전 유성구 노인복지관을 방문하여 임직원 25명이 청소·말동무·식사 보조 등의 봉사 활동을 진행했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">노인복지관 방문 봉사</p>
            <time class="gal-date">2024.09.14</time>
          </div>

          <div class="gallery-item" data-year="2024"
               data-title="환경정화 활동 — 대청호"
               data-date="2024.04.20"
               data-caption="대전 대청호 일대에서 임직원 30명이 환경정화 활동을 펼쳤습니다. 쓰레기 수거 및 생태 보호 캠페인을 함께 진행했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">환경정화 활동 — 대청호</p>
            <time class="gal-date">2024.04.20</time>
          </div>

          <div class="gallery-item" data-year="2024"
               data-title="독거노인 반찬 나눔"
               data-date="2024.06.08"
               data-caption="대전 대덕구 홀몸 어르신 가정 50세대를 방문하여 반찬과 생필품을 전달했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">독거노인 반찬 나눔</p>
            <time class="gal-date">2024.06.08</time>
          </div>

          <div class="gallery-item" data-year="2024"
               data-title="연말 위문품 전달"
               data-date="2024.12.21"
               data-caption="연말을 맞아 지역 사회복지관 및 독거노인 120세대에 위문품 꾸러미와 생필품을 전달했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">연말 위문품 전달</p>
            <time class="gal-date">2024.12.21</time>
          </div>

          <div class="gallery-item" data-year="2023"
               data-title="노인복지관 방문 봉사"
               data-date="2023.06.17"
               data-caption="유성구 관내 노인복지관을 방문, 임직원 22명이 식사 보조·청소·말벗 봉사를 진행했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">노인복지관 방문 봉사</p>
            <time class="gal-date">2023.06.17</time>
          </div>

          <div class="gallery-item" data-year="2023"
               data-title="사랑의 집수리 봉사"
               data-date="2023.08.19"
               data-caption="저소득 홀몸 어르신 3가구의 주거 환경 개선을 위한 집수리 봉사를 실시했습니다. 도배·수도·전기 등 수리를 완료했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">사랑의 집수리 봉사</p>
            <time class="gal-date">2023.08.19</time>
          </div>

          <div class="gallery-item" data-year="2023"
               data-title="환경정화 활동"
               data-date="2023.04.15"
               data-caption="대전도매시장 인근 하천 및 공원 일대에서 환경정화 봉사를 실시하였습니다. 임직원 28명이 참여했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">환경정화 활동</p>
            <time class="gal-date">2023.04.15</time>
          </div>

          <div class="gallery-item" data-year="2022"
               data-title="명절 위문 봉사"
               data-date="2022.09.10"
               data-caption="추석을 앞두고 지역 복지시설 2곳을 방문, 위문품 및 식료품을 전달하고 말벗 봉사를 진행했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">명절 위문 봉사</p>
            <time class="gal-date">2022.09.10</time>
          </div>

          <div class="gallery-item" data-year="2022"
               data-title="연말 불우이웃돕기"
               data-date="2022.12.17"
               data-caption="연말을 맞아 대전 지역 독거노인 및 저소득 가정 80세대에 생필품 꾸러미를 직접 전달했습니다."
               data-color="#e8f4eb">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">연말 불우이웃돕기</p>
            <time class="gal-date">2022.12.17</time>
          </div>

        </div><!-- /gallery-grid -->
      </div><!-- /activities -->

    </div><!-- /tab-wrap -->
  </div><!-- /sub-content -->
</div><!-- /sub-wrap -->

<script>
(function () {
  var filters = document.querySelectorAll('#vol-gallery ~ .yr-bar .yr-filter, .yr-filter');
  filters = document.querySelectorAll('.yr-filter');
  if (!filters.length) return;
  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filters.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      var yr = btn.dataset.year;
      document.querySelectorAll('#vol-gallery .gallery-item').forEach(function (item) {
        item.style.display = (yr === 'all' || item.dataset.year === yr) ? '' : 'none';
      });
    });
  });
})();
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
