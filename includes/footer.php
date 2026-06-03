</main>

<footer id="site-footer">

  <!-- 바로가기 링크 바 -->
  <div class="footer-quick-bar">
    <div class="footer-quick-inner">
      <span class="footer-quick-label">바로가기</span>
      <ul class="footer-quick-links">
        <li><a href="<?= BASE_PATH ?>/distribution/price.php">시세현황</a></li>
        <li><a href="<?= BASE_PATH ?>/distribution/auction-live.php">실시간경매현황</a></li>
        <li><a href="<?= BASE_PATH ?>/distribution/volume.php">반입물량</a></li>
        <li><a href="<?= BASE_PATH ?>/distribution/e-invoice.php">전자송품장</a></li>
        <li><a href="<?= BASE_PATH ?>/distribution/online-market.php">온라인도매시장</a></li>
        <li><a href="<?= BASE_PATH ?>/support/notice.php">공지사항</a></li>
        <li><a href="<?= BASE_PATH ?>/support/inquiry.php">문의하기</a></li>
      </ul>
    </div>
  </div>

  <!-- 푸터 본문 -->
  <div class="footer-body">
    <div class="footer-body-inner">

      <!-- 회사 정보 -->
      <div class="footer-info-wrap">
        <div class="footer-logo">
          <a href="<?= BASE_PATH ?>/">
            <img src="<?= BASE_PATH ?>/assets/images/logo/logo.png" alt="<?= SITE_NAME ?>"
                 onerror="this.style.display='none'">
            <span class="footer-logo-text"><?= SITE_NAME ?></span>
          </a>
        </div>
        <address class="footer-address">
          <strong><?= SITE_NAME ?></strong>
          대전광역시 유성구 도안대로 298<br>
          (대전농수산물도매시장 청과부류)<br>
          대표전화: <a href="tel:042-610-3400">042-610-3400</a>
          <span class="sep">|</span>팩스: 042-610-3419<br>
          사업자등록번호: 000-00-00000
        </address>
      </div>

      <!-- 메뉴 컬럼 -->
      <nav class="footer-nav" aria-label="푸터 메뉴">
        <?php foreach ($menu['menus'] as $sKey => $section): ?>
        <div class="footer-nav-col">
          <strong>
            <a href="<?= BASE_PATH ?>/<?= $sKey ?>/<?= array_key_first($section['pages']) ?>.php">
              <?= htmlspecialchars($section['label']) ?>
            </a>
          </strong>
          <ul>
            <?php foreach ($section['pages'] as $pKey => $pLabel): ?>
            <li><a href="<?= BASE_PATH ?>/<?= $sKey ?>/<?= $pKey ?>.php"><?= htmlspecialchars($pLabel) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </nav>

    </div>
  </div>

  <!-- 저작권 바 -->
  <div class="footer-bottom">
    <div class="footer-bottom-inner">
      <p class="copyright">
        Copyright &copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.
      </p>
      <ul class="footer-policy">
        <li><a href="#">개인정보처리방침</a></li>
        <li><a href="#">이용약관</a></li>
        <li><a href="<?= BASE_PATH ?>/support/sitemap.php">사이트맵</a></li>
      </ul>
    </div>
  </div>

</footer>

<script src="<?= BASE_PATH ?>/assets/js/common.js"></script>
<script src="<?= BASE_PATH ?>/assets/js/main.js"></script>
</body>
</html>
