<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'store');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/company.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">매장구성</h2>

    <div class="store-map-wrap">
      <img
        src="/assets/images/store-map.jpg"
        alt="매장 구성도"
        class="store-map-img"
        id="storeMapImg"
      >
      <p class="store-map-hint">이미지를 클릭하면 크게 볼 수 있습니다.</p>
    </div>

    <!-- 라이트박스 -->
    <div class="lightbox" id="lightbox">
      <button class="lightbox-close" id="lightboxClose" aria-label="닫기">&#10005;</button>
      <img src="/assets/images/store-map.jpg" alt="매장 구성도 확대" class="lightbox-img">
    </div>

  </div>
</div>

<script>
(function () {
  var img      = document.getElementById('storeMapImg');
  var box      = document.getElementById('lightbox');
  var closeBtn = document.getElementById('lightboxClose');

  function open()  { box.classList.add('is-open');    document.body.style.overflow = 'hidden'; }
  function close() { box.classList.remove('is-open'); document.body.style.overflow = ''; }

  img.addEventListener('click', open);
  closeBtn.addEventListener('click', close);
  box.addEventListener('click', function (e) { if (e.target === box) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
