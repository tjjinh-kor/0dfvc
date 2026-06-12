<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('social', 'volunteer');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/social.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">복지관후원</h2>

    <div class="tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="overview" role="tab" aria-selected="true">소개</button></li>
        <li><button class="tab-btn" data-tab="activities" role="tab" aria-selected="false">활동사진</button></li>
      </ul>

      <!-- ===== 소개 탭 ===== -->
      <div class="tab-panel is-active" data-tab="overview" role="tabpanel">

        <p class="sv-lead">
          대전청과는 지역 복지기관과 함께 <strong>신선한 농산물 나눔</strong>을 통해
          따뜻한 지역사회를 만들어가고 있습니다.
          매월 1회 정기 나눔 행사를 진행하며, 각 기관 관계자들이 참석하여
          제철 과일과 채소를 전달받고 지역사회와 함께하는 나눔 활동을 이어가고 있습니다.
        </p>

        <div class="sv-stats">
          <div class="sv-stat">
            <span class="sv-stat-num">7</span>
            <span class="sv-stat-label">후원 기관</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">월 1회</span>
            <span class="sv-stat-label">정기 나눔</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">12회</span>
            <span class="sv-stat-label">연간 후원</span>
          </div>
          <div class="sv-stat">
            <span class="sv-stat-num">제철</span>
            <span class="sv-stat-label">농산물 전달</span>
          </div>
        </div>

        <div class="sv-section">
          <h3 class="sv-section-title">후원 기관</h3>
          <div class="org-card-grid">

            <div class="org-card">
              <div class="org-card-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              </div>
              <span class="org-card-name">지역 노인복지관</span>
            </div>

            <div class="org-card">
              <div class="org-card-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              </div>
              <span class="org-card-name">재가노인복지 기관</span>
            </div>

            <div class="org-card">
              <div class="org-card-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              </div>
              <span class="org-card-name">지역 노인복지관</span>
            </div>

            <div class="org-card">
              <div class="org-card-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              </div>
              <span class="org-card-name">노인종합복지관</span>
            </div>

            <div class="org-card">
              <div class="org-card-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              </div>
              <span class="org-card-name">지역 사회복지관</span>
            </div>

            <div class="org-card">
              <div class="org-card-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              </div>
              <span class="org-card-name">노인복지센터</span>
            </div>

            <div class="org-card">
              <div class="org-card-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              </div>
              <span class="org-card-name">지역 자원봉사단체</span>
            </div>

          </div>
        </div>

        <div class="sv-section">
          <h3 class="sv-section-title">운영 방식</h3>
          <ul class="sv-act-list">
            <li>매월 1회 정기 나눔 행사 진행</li>
            <li>각 기관 관계자 참석 후 제철 농산물 전달</li>
            <li>대전도매시장 유통 품목 활용으로 신선도 보장</li>
            <li>기관별 필요 품목 협의 후 우선 지원</li>
            <li>임직원 참여를 통한 지속적 나눔 문화 형성</li>
            <li>계절·명절 특별 나눔 병행 운영</li>
          </ul>
        </div>

      </div><!-- /overview -->

      <!-- ===== 활동사진 탭 ===== -->
      <?php
      $volResult  = apiGet('/api/social-gallery?category=volunteer');
      $volGallery = (isset($volResult['data']) && is_array($volResult['data'])) ? $volResult['data'] : [];
      $volYears   = [];
      foreach ($volGallery as $gi) {
          if (empty($gi['event_date'])) continue;
          $y = substr($gi['event_date'], 0, 4);
          if (!in_array($y, $volYears, true)) $volYears[] = $y;
      }
      rsort($volYears);
      ?>
      <div class="tab-panel" data-tab="activities" role="tabpanel">

        <?php if (!empty($volGallery)): ?>
        <div class="yr-bar">
          <span class="yr-bar-label">연도별 보기</span>
          <div class="filter-tabs">
            <button class="filter-tab is-active yr-filter" data-year="all">전체</button>
            <?php foreach ($volYears as $y): ?>
            <button class="filter-tab yr-filter" data-year="<?= e($y) ?>"><?= e($y) ?>년</button>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <div class="gallery-grid" id="vol-gallery">
          <?php if (empty($volGallery)): ?>
          <div class="gal-empty">등록된 활동사진이 없습니다.</div>
          <?php else: foreach ($volGallery as $gi):
            $year    = substr($gi['event_date'] ?? '', 0, 4);
            $dateStr = str_replace('-', '.', $gi['event_date'] ?? '');
            $imgUrl  = $gi['image_url'] ?? '';
          ?>
          <div class="gallery-item" data-year="<?= e($year) ?>"
               data-title="<?= htmlspecialchars($gi['title'],    ENT_QUOTES, 'UTF-8') ?>"
               data-date="<?= e($dateStr) ?>"
               data-caption="<?= htmlspecialchars($gi['caption'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
               data-color="#e8f4eb"
               <?= $imgUrl ? 'data-src="' . e($imgUrl) . '"' : '' ?>>
            <div class="gallery-thumb">
              <?php if ($imgUrl): ?>
              <img src="<?= e($imgUrl) ?>" alt="<?= htmlspecialchars($gi['title'], ENT_QUOTES, 'UTF-8') ?>"
                   style="width:100%;height:100%;object-fit:cover">
              <?php else: ?>
              <div class="gal-ph" style="background:#e8f4eb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <?php endif; ?>
              <div class="gal-overlay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                사진 보기
              </div>
            </div>
            <p class="gal-title"><?= htmlspecialchars($gi['title'], ENT_QUOTES, 'UTF-8') ?></p>
            <time class="gal-date"><?= e($dateStr) ?></time>
          </div>
          <?php endforeach; endif; ?>
        </div><!-- /gallery-grid -->
      </div><!-- /activities -->

    </div><!-- /tab-wrap -->
  </div><!-- /sub-content -->
</div><!-- /sub-wrap -->

<script>
(function () {
  /* ── 탭 전환 ─────────────────────────────────────────── */
  var tabWrap = document.querySelector('.tab-wrap');
  if (tabWrap) {
    tabWrap.dataset.tabInit = '1'; // tab.js 중복 초기화 방지
    var tabBtns   = tabWrap.querySelectorAll('.tab-btn');
    var tabPanels = tabWrap.querySelectorAll('.tab-panel');

    function activateTab(tabId) {
      tabBtns.forEach(function (b) {
        var on = b.dataset.tab === tabId;
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      tabPanels.forEach(function (p) {
        p.classList.toggle('is-active', p.dataset.tab === tabId);
      });
      if (history.replaceState) history.replaceState(null, '', '#' + tabId);
    }

    tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () { activateTab(btn.dataset.tab); });
    });

    var initHash = (location.hash || '').slice(1);
    activateTab(tabWrap.querySelector('.tab-btn[data-tab="' + initHash + '"]') ? initHash : 'overview');
  }

  /* ── 연도 필터 ───────────────────────────────────────── */
  var filters = document.querySelectorAll('.yr-filter');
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
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
