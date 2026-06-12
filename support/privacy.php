<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu              = getCurrentMenu('support', 'notice');
$menu['page']      = 'privacy';
$menu['pageLabel'] = '개인정보처리방침';
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/support.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">개인정보처리방침</h2>

    <p class="prv-lead">
      <strong>대전청과(주)</strong>는 「개인정보 보호법」 및 관련 법령에 따라
      이용자의 개인정보를 안전하게 관리하고 있습니다.
      본 방침은 회사가 수집하는 개인정보의 항목, 이용 목적, 보유 기간 및
      이용자의 권리에 관한 사항을 안내합니다.
    </p>

    <!-- 1. 수집하는 개인정보 항목 -->
    <div class="prv-section">
      <h3 class="prv-section-title">1. 수집하는 개인정보 항목</h3>
      <ul class="prv-list">
        <li>
          문의하기 서비스: 이름, 연락처(전화번호), 이메일 주소, 문의 내용
        </li>
        <li>
          서비스 이용 과정 자동 수집: 접속 IP 주소, 쿠키, 방문 일시, 이용 기록
        </li>
      </ul>
    </div>

    <!-- 2. 수집 및 이용 목적 -->
    <div class="prv-section">
      <h3 class="prv-section-title">2. 개인정보 수집 및 이용 목적</h3>
      <ul class="prv-list">
        <li>고객 문의 접수 및 처리, 민원 답변</li>
        <li>서비스 이용 현황 파악 및 품질 개선</li>
        <li>관련 법령에 따른 의무 이행</li>
      </ul>
    </div>

    <!-- 3. 보유 및 이용 기간 -->
    <div class="prv-section">
      <h3 class="prv-section-title">3. 개인정보 보유 및 이용 기간</h3>
      <p style="font-size:14px;line-height:1.8;color:var(--clr-text);margin-bottom:14px">
        수집한 개인정보는 이용 목적 달성 시 지체 없이 파기하는 것을 원칙으로 합니다.
        다만, 관계 법령에 따라 보존이 필요한 경우에는 아래 기간 동안 보관합니다.
      </p>
      <ul class="prv-list">
        <li>소비자 불만 또는 분쟁처리 기록 <em>— 3년 (전자상거래 등에서의 소비자보호에 관한 법률)</em></li>
        <li>계약 또는 청약철회에 관한 기록 <em>— 5년 (전자상거래 등에서의 소비자보호에 관한 법률)</em></li>
        <li>접속 로그 기록 <em>— 3개월 (통신비밀보호법)</em></li>
      </ul>
    </div>

    <!-- 4. 제3자 제공 -->
    <div class="prv-section">
      <h3 class="prv-section-title">4. 개인정보의 제3자 제공</h3>
      <p style="font-size:14px;line-height:1.8;color:var(--clr-text);margin-bottom:14px">
        대전청과(주)는 원칙적으로 이용자의 개인정보를 외부에 제공하지 않습니다.
        단, 아래의 경우에는 예외로 합니다.
      </p>
      <ul class="prv-list">
        <li>이용자가 사전에 동의한 경우</li>
        <li>법령의 규정에 의거하거나, 수사 목적으로 법령에 정해진 절차와 방법에 따라 수사기관의 요구가 있는 경우</li>
      </ul>
    </div>

    <!-- 5. 개인정보 파기 절차 및 방법 -->
    <div class="prv-section">
      <h3 class="prv-section-title">5. 개인정보 파기 절차 및 방법</h3>
      <ul class="prv-list">
        <li>전자적 파일 형태: 복원이 불가능한 기술적 방법으로 영구 삭제</li>
        <li>출력물·서면: 분쇄기로 분쇄하거나 소각하여 파기</li>
      </ul>
    </div>

    <!-- 6. 정보주체의 권리·의무 -->
    <div class="prv-section">
      <h3 class="prv-section-title">6. 정보주체의 권리·의무 및 행사 방법</h3>
      <p style="font-size:14px;line-height:1.8;color:var(--clr-text);margin-bottom:14px">
        이용자는 언제든지 아래 권리를 행사할 수 있으며, 대표전화 또는 서면 요청을 통해 처리 가능합니다.
      </p>
      <ul class="prv-list">
        <li>개인정보 처리 현황 열람 요청</li>
        <li>오류 등이 있을 경우 정정 요청</li>
        <li>삭제 및 처리 정지 요청</li>
      </ul>
    </div>

    <!-- 7. 개인정보 보호책임자 -->
    <div class="prv-section">
      <h3 class="prv-section-title">7. 개인정보 보호책임자</h3>
      <div class="prv-info-box">
        <strong>대전청과(주)</strong>
        소재지: 대전광역시 대덕구 한밭대로 987 (오정농수산물도매시장)<br>
        대표전화: 042-622-7750 &nbsp;|&nbsp; 팩스: 042-610-3419<br>
        문의: <a href="/support/inquiry.php" style="color:var(--clr-primary)">문의하기 페이지</a>를 통해 접수하실 수 있습니다.
      </div>
    </div>

    <p class="prv-date">본 방침은 2024년 1월 1일부터 시행됩니다.</p>

  </div><!-- /sub-content -->
</div><!-- /sub-wrap -->

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
