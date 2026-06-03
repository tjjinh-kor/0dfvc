<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('social', 'kimchi');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<link rel="stylesheet" href="/assets/css/social.css">
<style>
/* 김장행사 하이라이트 박스 */
.kimchi-highlight {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-bottom: 28px;
}
.kimchi-hl-card {
  text-align: center;
  padding: 22px 12px;
  border-radius: var(--radius);
  border: 1px solid var(--clr-border);
  background: var(--clr-bg);
}
.kimchi-hl-card .kh-icon { font-size: 30px; line-height: 1; margin-bottom: 10px; }
.kimchi-hl-card .kh-num  { display: block; font-size: 24px; font-weight: 800; color: var(--clr-primary); margin-bottom: 4px; }
.kimchi-hl-card .kh-label { font-size: 12.5px; color: var(--clr-text-sub); }
@media (max-width: 600px) { .kimchi-highlight { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 400px) { .kimchi-highlight { grid-template-columns: 1fr; } }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">김장나눔행사</h2>

    <div class="tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="overview" role="tab" aria-selected="true">개요</button></li>
        <li><button class="tab-btn" data-tab="activities" role="tab" aria-selected="false">활동내역</button></li>
      </ul>

      <!-- ===== 개요 탭 ===== -->
      <div class="tab-panel is-active" data-tab="overview" role="tabpanel">

        <p class="sv-lead">
          대전청과(주)의 <strong>김장나눔행사</strong>는 매년 11~12월 지역 독거노인·저소득 가정에
          직접 담근 김장김치를 무료로 전달하는 사회공헌 행사입니다.
          임직원 및 지역 자원봉사자가 함께 참여하여 김장을 준비하고,
          이웃과 따뜻한 겨울을 나눕니다.
        </p>

        <div class="kimchi-highlight">
          <div class="kimchi-hl-card">
            <div class="kh-icon">🥬</div>
            <span class="kh-num">7<small style="font-size:.55em;font-weight:600">회</small></span>
            <span class="kh-label">누적 행사 횟수</span>
          </div>
          <div class="kimchi-hl-card">
            <div class="kh-icon">🫙</div>
            <span class="kh-num">2,000<small style="font-size:.45em;font-weight:600">포기</small></span>
            <span class="kh-label">2024년 김장 규모</span>
          </div>
          <div class="kimchi-hl-card">
            <div class="kh-icon">🏘</div>
            <span class="kh-num">300<small style="font-size:.45em;font-weight:600">가구</small></span>
            <span class="kh-label">2024년 수혜 가구</span>
          </div>
        </div>

        <div class="sv-section">
          <h3 class="sv-section-title">행사 운영 방식</h3>
          <ul class="sv-act-list">
            <li>임직원 + 지역 자원봉사자 공동 김장 담그기</li>
            <li>독거노인·저소득 가정 직접 방문 배달</li>
            <li>지역 복지시설 및 사회복지관 배분</li>
            <li>국내산 배추·무 등 신선 식재료 사용</li>
            <li>매년 배포 규모 확대 (연평균 +10%)</li>
            <li>지역 협력 기관과 공동 배달 봉사</li>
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

        <div class="gallery-grid" id="kim-gallery">

          <div class="gallery-item" data-year="2024"
               data-title="제7회 김장나눔 행사"
               data-date="2024.11.23"
               data-caption="임직원 및 자원봉사자 80여 명이 참여하여 배추 2,000포기 분량의 김장김치를 담갔습니다. 대전 전역 약 300 가구에 배분했습니다."
               data-color="#fce4ec">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fce4ec">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#b00020" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(176,0,32,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">제7회 김장나눔 행사</p>
            <time class="gal-date">2024.11.23</time>
          </div>

          <div class="gallery-item" data-year="2024"
               data-title="저소득 가정 직접 배달"
               data-date="2024.11.30"
               data-caption="봉사단원들이 직접 대전 대덕·동구 지역 독거노인 가정 150세대를 방문하여 김장김치와 쌀을 전달했습니다."
               data-color="#fce4ec">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fce4ec">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#b00020" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(176,0,32,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">저소득 가정 직접 배달</p>
            <time class="gal-date">2024.11.30</time>
          </div>

          <div class="gallery-item" data-year="2023"
               data-title="제6회 김장나눔 행사"
               data-date="2023.11.18"
               data-caption="배추 1,800포기 분량의 김장김치를 담가 대전 지역 260여 가구에 배분했습니다. 지역 복지관 3곳과 협력하여 진행했습니다."
               data-color="#fce4ec">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fce4ec">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#b00020" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(176,0,32,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">제6회 김장나눔 행사</p>
            <time class="gal-date">2023.11.18</time>
          </div>

          <div class="gallery-item" data-year="2023"
               data-title="취약계층 가정 배달 봉사"
               data-date="2023.12.02"
               data-caption="복지사각지대 가정 100세대를 곰두리봉사단이 직접 방문하여 김장김치를 전달하고 안부를 확인했습니다."
               data-color="#fce4ec">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fce4ec">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#b00020" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(176,0,32,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">취약계층 가정 배달 봉사</p>
            <time class="gal-date">2023.12.02</time>
          </div>

          <div class="gallery-item" data-year="2022"
               data-title="제5회 김장나눔 행사"
               data-date="2022.12.03"
               data-caption="2022년 12월, 배추 1,500포기를 담가 대전 지역 220여 가구에 전달했습니다. 지역 어르신들의 겨울 식탁을 따뜻하게 채웠습니다."
               data-color="#fce4ec">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fce4ec">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#b00020" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(176,0,32,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">제5회 김장나눔 행사</p>
            <time class="gal-date">2022.12.03</time>
          </div>

          <div class="gallery-item" data-year="2022"
               data-title="복지시설 김치 배분"
               data-date="2022.12.10"
               data-caption="지역 노인요양원 및 장애인 복지시설 5곳에 김장김치를 배분했습니다. 시설 입소자 350명에게 전달되었습니다."
               data-color="#fce4ec">
            <div class="gallery-thumb">
              <div class="gal-ph" style="background:#fce4ec">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#b00020" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <div class="gal-overlay" style="background:rgba(176,0,32,.82)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title">복지시설 김치 배분</p>
            <time class="gal-date">2022.12.10</time>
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
      document.querySelectorAll('#kim-gallery .gallery-item').forEach(function (item) {
        item.style.display = (yr === 'all' || item.dataset.year === yr) ? '' : 'none';
      });
    });
  });
})();
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
