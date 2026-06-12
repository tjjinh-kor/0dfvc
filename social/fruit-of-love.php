<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('social', 'fruit-of-love');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/social.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">지역사회후원</h2>

    <p class="sv-lead">
      <strong>지속적인 나눔과 후원을 통해 지역사회와 함께 성장하는 대전청과</strong><br>
      지역 사회복지기관과 자치단체에 대한 연간 정기 후원으로
      대전 지역 취약계층 지원과 복지 환경 개선에 함께합니다.
    </p>

    <!-- 현황 요약 -->
    <div class="sv-stats">
      <div class="sv-stat">
        <span class="sv-stat-num">2</span>
        <span class="sv-stat-label">후원 기관</span>
      </div>
      <div class="sv-stat">
        <span class="sv-stat-num">연간</span>
        <span class="sv-stat-label">정기 후원</span>
      </div>
      <div class="sv-stat">
        <span class="sv-stat-num">2개구</span>
        <span class="sv-stat-label">지역사회 협력</span>
      </div>
      <div class="sv-stat">
        <span class="sv-stat-num">지속</span>
        <span class="sv-stat-label">나눔 실천</span>
      </div>
    </div>

    <!-- 후원 기관 카드 -->
    <div class="donation-cards">

      <div class="donation-card">
        <div class="donation-card-head">
          <strong>대전광역시 사랑의열매</strong>
          <span>사회복지공동모금회 대전지역본부</span>
        </div>
        <div class="donation-card-body">
          <div class="community-badge">연간 정기 후원</div>
          <p class="donation-desc">
            대전 지역 취약계층의 생계·의료·주거 복지 프로그램 운영을
            사회복지공동모금회를 통해 체계적으로 지원합니다.
          </p>
          <ul class="event-detail-list" style="margin-top:12px">
            <li>저소득 가정 생계·의료 지원</li>
            <li>복지 취약계층 주거 환경 개선</li>
            <li>복지 프로그램 운영 지원</li>
            <li>대전광역시 지정 기탁</li>
          </ul>
        </div>
      </div>

      <div class="donation-card">
        <div class="donation-card-head">
          <strong>대덕구청 지역사회 후원</strong>
          <span>대전광역시 대덕구청</span>
        </div>
        <div class="donation-card-body">
          <div class="community-badge">연간 정기 후원</div>
          <p class="donation-desc">
            대덕구 지역 복지 소외계층 지원 및 복지시설 운영 활성화를 위해
            대덕구청과 협력하여 지역사회 나눔을 이어갑니다.
          </p>
          <ul class="event-detail-list" style="margin-top:12px">
            <li>복지 소외계층 직접 지원</li>
            <li>지역 복지시설 운영 지원</li>
            <li>대덕구 지역사회 협력 강화</li>
            <li>정기 후원금 직접 전달</li>
          </ul>
        </div>
      </div>

    </div>

    <!-- 후원 기관 현황 -->
    <div class="sv-section">
      <h3 class="sv-section-title">후원 기관 현황</h3>
      <div class="donation-tbl-wrap">
        <table class="donation-tbl">
          <thead>
            <tr>
              <th>후원 기관</th>
              <th>후원 구분</th>
              <th>지원 대상</th>
              <th>지원 내용</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>대전광역시 사랑의열매<br><small style="color:var(--clr-text-sub);font-size:12px">사회복지공동모금회 대전지역본부</small></td>
              <td class="td-center">연간 정기 후원</td>
              <td>저소득·취약계층</td>
              <td>생계·의료·주거 복지 프로그램 운영 지원</td>
            </tr>
            <tr>
              <td>대덕구청<br><small style="color:var(--clr-text-sub);font-size:12px">대전광역시 대덕구청 복지과</small></td>
              <td class="td-center">연간 정기 후원</td>
              <td>복지 소외계층</td>
              <td>지역 복지시설 운영 활성화 지원</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 나눔의 가치 -->
    <div class="sv-section">
      <h3 class="sv-section-title">나눔의 가치</h3>
      <div class="fol-pillar-grid">

        <div class="fol-pillar">
          <div class="fol-pillar-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
          </div>
          <div class="fol-pillar-text">
            <strong>취약계층 지원</strong>
            <p>저소득·독거노인 등 복지 사각지대 해소에 기여합니다.</p>
          </div>
        </div>

        <div class="fol-pillar">
          <div class="fol-pillar-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
          </div>
          <div class="fol-pillar-text">
            <strong>복지기관 협력</strong>
            <p>지역 복지기관과의 협력으로 나눔의 효과를 극대화합니다.</p>
          </div>
        </div>

        <div class="fol-pillar">
          <div class="fol-pillar-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
          </div>
          <div class="fol-pillar-text">
            <strong>연간 정기 나눔</strong>
            <p>일회성이 아닌 연간 정기 후원으로 지속 가능한 나눔을 실천합니다.</p>
          </div>
        </div>

        <div class="fol-pillar">
          <div class="fol-pillar-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <circle cx="12" cy="12" r="10"/>
              <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
              <line x1="2" y1="12" x2="22" y2="12"/>
            </svg>
          </div>
          <div class="fol-pillar-text">
            <strong>지역사회 기여</strong>
            <p>공영도매시장으로서 지역사회와 함께 성장하는 책임을 다합니다.</p>
          </div>
        </div>

      </div>
    </div>

  </div><!-- /sub-content -->
</div><!-- /sub-wrap -->

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
