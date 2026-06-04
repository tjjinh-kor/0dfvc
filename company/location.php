<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'location');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/company.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">찾아오시는 길</h2>

    <div class="location-wrap">

      <!-- 카카오맵 iframe -->
      <iframe
        src="https://maps.google.com/maps?q=대전광역시+대덕구+한밭대로+987+오정농수산물도매시장&t=m&z=16&output=embed&hl=ko"
        style="width:100%;height:420px;border:0;border-radius:16px;"
        title="대전청과 위치 지도"
        allowfullscreen
        loading="lazy">
      </iframe>

      <!-- 지도 앱 바로가기 -->
      <div class="location-btns">
        <a href="https://map.kakao.com/link/search/대전광역시 대덕구 한밭대로 987 오정농수산물도매시장"
           class="btn-map btn-kakao"
           target="_blank" rel="noopener">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C8.1 2 5 5.1 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.9-3.1-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
          </svg>
          카카오맵으로 보기
        </a>
        <a href="https://map.naver.com/v5/search/대전광역시 대덕구 한밭대로 987"
           class="btn-map btn-naver"
           target="_blank" rel="noopener">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C8.1 2 5 5.1 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.9-3.1-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
          </svg>
          네이버지도로 보기
        </a>
      </div>

      <!-- 주소 + 교통 정보 -->
      <div class="location-info-grid">

        <!-- 주소 / 연락처 -->
        <div class="location-card">
          <div class="location-card-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            주소 및 연락처
          </div>
          <div class="location-item">
            <span class="location-item-label">주소</span>
            <span class="location-item-val">대전광역시 대덕구 한밭대로 987<br>오정농수산물도매시장 내 대전청과(주)</span>
          </div>
          <div class="location-item">
            <span class="location-item-label">과일부</span>
            <span class="location-item-val"><a href="tel:042-632-7750">042-632-7750~3</a></span>
          </div>
          <div class="location-item">
            <span class="location-item-label">채소부</span>
            <span class="location-item-val"><a href="tel:042-636-5025">042-636-5025~6</a></span>
          </div>
          <div class="location-item">
            <span class="location-item-label">경매시간</span>
            <span class="location-item-val">새벽 02:00 ~ 완료 시<br>(연중무휴, 공휴일 운영)</span>
          </div>
        </div>

        <!-- 교통편 -->
        <div class="location-card">
          <div class="location-card-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="1" y="3" width="15" height="13"/>
              <path d="M16 8h4l3 3v5h-7V8z"/>
              <circle cx="5.5" cy="18.5" r="2.5"/>
              <circle cx="18.5" cy="18.5" r="2.5"/>
            </svg>
            교통편 안내
          </div>
          <div class="location-item">
            <span class="location-item-label">버스</span>
            <span class="location-item-val">
              <strong>오정농수산물도매시장 정류장 하차</strong><br>
              · 102번
            </span>
          </div>
          <div class="location-item">
            <span class="location-item-label">주차</span>
            <span class="location-item-val">시장 내 주차장 이용 가능</span>
          </div>
        </div>

      </div><!-- /.location-info-grid -->
    </div><!-- /.location-wrap -->
  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
