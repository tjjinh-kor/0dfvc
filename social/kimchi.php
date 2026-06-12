<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('social', 'kimchi');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/social.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">나눔행사</h2>

    <div class="tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="overview" role="tab" aria-selected="true">소개</button></li>
        <li><button class="tab-btn" data-tab="activities" role="tab" aria-selected="false">활동사진</button></li>
      </ul>

      <!-- ===== 소개 탭 ===== -->
      <div class="tab-panel is-active" data-tab="overview" role="tabpanel">

        <p class="sv-lead">
          대전청과는 지역사회와 함께 <strong>따뜻한 식탁과 정</strong>을 나누는 활동을
          지속적으로 이어가고 있습니다.
          김장나눔과 짜장면 무료나눔을 통해 지역 어르신 및 취약계층과
          한 끼의 온기를 함께 나눕니다.
        </p>

        <div class="event-card-grid">

          <?php $kimchiImg = dirname(__DIR__) . '/assets/images/social/kimchi-card.jpg'; ?>
          <div class="event-card">
            <div class="event-card-photo">
              <?php if (file_exists($kimchiImg)): ?>
              <img src="/assets/images/social/kimchi-card.jpg" alt="김장나눔 행사" style="width:100%;height:100%;object-fit:cover">
              <?php else: ?>
              <div class="event-ph" style="background:#fce4ec">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#b00020" stroke-width="1.2" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <?php endif; ?>
            </div>
            <div class="event-card-body">
              <span class="event-badge">매년 1회 · 김장철</span>
              <h3 class="event-card-title">김장나눔 행사</h3>
              <p class="event-card-desc">
                매년 11~12월 김장철에 임직원 및 지역 자원봉사자가 함께
                직접 김장을 담가 지역 취약계층 가정과 복지시설에 전달합니다.
                국내산 배추와 신선 식재료를 사용하여
                이웃과 따뜻한 겨울을 나눕니다.
              </p>
              <ul class="event-detail-list">
                <li>임직원 · 자원봉사자 공동 참여</li>
                <li>독거노인 · 저소득 가정 직접 배달</li>
                <li>지역 복지시설 협력 배분</li>
              </ul>
            </div>
          </div>

          <?php $jjajangImg = dirname(__DIR__) . '/assets/images/social/jjajang-card.jpg'; ?>
          <div class="event-card">
            <div class="event-card-photo">
              <?php if (file_exists($jjajangImg)): ?>
              <img src="/assets/images/social/jjajang-card.jpg" alt="짜장면 무료나눔" style="width:100%;height:100%;object-fit:cover">
              <?php else: ?>
              <div class="event-ph" style="background:#e3f2fd">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#1565c0" stroke-width="1.2" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <?php endif; ?>
            </div>
            <div class="event-card-body">
              <span class="event-badge">월 2회 · 정기 운영</span>
              <h3 class="event-card-title">짜장면 무료나눔</h3>
              <p class="event-card-desc">
                매월 2회 복지관 및 지역기관을 방문하여
                어르신과 지역주민에게 짜장면을 무료로 제공합니다.
                한 끼의 따뜻한 식사를 함께 나누며
                지역과 소통하는 나눔 활동입니다.
              </p>
              <ul class="event-detail-list">
                <li>복지관 · 지역기관 방문 운영</li>
                <li>어르신 및 취약계층 대상</li>
                <li>연중 정기 운영 (월 2회)</li>
              </ul>
            </div>
          </div>

        </div><!-- /event-card-grid -->

      </div><!-- /overview -->

      <!-- ===== 활동사진 탭 ===== -->
      <?php
      $kimResult     = apiGet('/api/social-gallery?category=sharing');
      $kimGallery    = (isset($kimResult['data']) && is_array($kimResult['data'])) ? $kimResult['data'] : [];
      $kimHasKimchi  = false;
      $kimHasJjajang = false;
      foreach ($kimGallery as $gi) {
          if ($gi['event_type'] === 'kimchi')  $kimHasKimchi  = true;
          if ($gi['event_type'] === 'jjajang') $kimHasJjajang = true;
      }
      ?>
      <div class="tab-panel" data-tab="activities" role="tabpanel">

        <?php if (!empty($kimGallery)): ?>
        <div class="yr-bar">
          <span class="yr-bar-label">행사 구분</span>
          <div class="filter-tabs">
            <button class="filter-tab is-active ev-filter" data-ev="all">전체</button>
            <?php if ($kimHasKimchi):  ?><button class="filter-tab ev-filter" data-ev="kimchi">김장나눔</button><?php endif; ?>
            <?php if ($kimHasJjajang): ?><button class="filter-tab ev-filter" data-ev="jjajang">짜장면나눔</button><?php endif; ?>
          </div>
        </div>
        <?php endif; ?>

        <div class="gallery-grid" id="kim-gallery">
          <?php if (empty($kimGallery)): ?>
          <div class="gal-empty">등록된 활동사진이 없습니다.</div>
          <?php else: foreach ($kimGallery as $gi):
            $ev      = $gi['event_type'] ?? 'kimchi';
            $dateStr = str_replace('-', '.', $gi['event_date'] ?? '');
            $imgUrl  = $gi['image_url'] ?? '';
            $phBg    = $ev === 'jjajang' ? '#e3f2fd' : '#fce4ec';
            $phStroke = $ev === 'jjajang' ? '#1565c0' : '#b00020';
            $ovBg    = $ev === 'jjajang' ? 'rgba(21,101,192,.82)' : 'rgba(176,0,32,.82)';
          ?>
          <div class="gallery-item" data-ev="<?= e($ev) ?>"
               data-title="<?= htmlspecialchars($gi['title'],    ENT_QUOTES, 'UTF-8') ?>"
               data-date="<?= e($dateStr) ?>"
               data-caption="<?= htmlspecialchars($gi['caption'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
               data-color="<?= e($phBg) ?>"
               <?= $imgUrl ? 'data-src="' . e($imgUrl) . '"' : '' ?>>
            <div class="gallery-thumb">
              <?php if ($imgUrl): ?>
              <img src="<?= e($imgUrl) ?>" alt="<?= htmlspecialchars($gi['title'], ENT_QUOTES, 'UTF-8') ?>"
                   style="width:100%;height:100%;object-fit:cover">
              <?php else: ?>
              <div class="gal-ph" style="background:<?= e($phBg) ?>">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="<?= e($phStroke) ?>" stroke-width="1.3" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>사진 준비 중</span>
              </div>
              <?php endif; ?>
              <div class="gal-overlay" style="background:<?= e($ovBg) ?>">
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

  /* ── 행사구분 필터 ───────────────────────────────────── */
  var filters = document.querySelectorAll('.ev-filter');
  if (!filters.length) return;
  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filters.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      var ev = btn.dataset.ev;
      document.querySelectorAll('#kim-gallery .gallery-item').forEach(function (item) {
        item.style.display = (ev === 'all' || item.dataset.ev === ev) ? '' : 'none';
      });
    });
  });
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
