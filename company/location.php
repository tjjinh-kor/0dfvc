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

      <!-- 카카오맵 -->
      <div id="kakao-map"></div>

      <!-- 지도 앱 바로가기 -->
      <div class="location-btns">
        <a href="https://map.kakao.com/link/to/대전청과,36.3594,127.3341"
           class="btn-map btn-kakao"
           target="_blank" rel="noopener">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C8.1 2 5 5.1 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.9-3.1-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
          </svg>
          카카오맵으로 보기
        </a>
        <a href="https://map.naver.com/v5/search/대전광역시 유성구 도안대로 298"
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
            <span class="location-item-val">대전광역시 유성구 도안대로 298<br>(대전농수산물도매시장 청과부류)</span>
          </div>
          <div class="location-item">
            <span class="location-item-label">대표전화</span>
            <span class="location-item-val"><a href="tel:042-610-3400">042-610-3400</a></span>
          </div>
          <div class="location-item">
            <span class="location-item-label">팩스</span>
            <span class="location-item-val">042-610-3419</span>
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
              <strong>농수산물도매시장 정류장 하차</strong><br>
              · 급행 1번 · 102번 · 201번
            </span>
          </div>
          <div class="location-item">
            <span class="location-item-label">지하철</span>
            <span class="location-item-val">
              1호선 <strong>반석역</strong> 하차 후 택시 약 10분
            </span>
          </div>
          <div class="location-item">
            <span class="location-item-label">자가용</span>
            <span class="location-item-val">
              호남고속도로 <strong>서대전IC</strong>에서 도안대로 방면 약 10분<br>
              지하 주차장 무료 이용 가능
            </span>
          </div>
        </div>

      </div><!-- /.location-info-grid -->
    </div><!-- /.location-wrap -->
  </div>
</div>

<!-- 카카오맵 API -->
<script type="text/javascript"
        src="//dapi.kakao.com/v2/maps/sdk.js?appkey=YOUR_KAKAO_KEY&libraries=services">
</script>
<script>
(function () {
  var container = document.getElementById('kakao-map');
  var options = {
    center: new kakao.maps.LatLng(36.3594, 127.3341),
    level: 4
  };
  var map = new kakao.maps.Map(container, options);

  /* 마커 */
  var markerPos = new kakao.maps.LatLng(36.3594, 127.3341);
  var marker = new kakao.maps.Marker({ position: markerPos });
  marker.setMap(map);

  /* 인포윈도우 */
  var infowindow = new kakao.maps.InfoWindow({
    content: '<div style="padding:8px 12px;font-size:13px;font-weight:700;color:#1a5c2a;">대전청과(주)</div>'
  });
  infowindow.open(map, marker);
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
