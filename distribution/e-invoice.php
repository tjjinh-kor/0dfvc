<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'e-invoice');
require_once dirname(__DIR__) . '/common/header.php';
?>
<style>
.einvoice-hero {
  background: linear-gradient(135deg, var(--clr-primary-lt) 0%, #d4edda 100%);
  border: 1px solid #c8e6c9;
  border-radius: var(--radius);
  padding: 32px 36px;
  margin-bottom: 28px;
  display: flex;
  align-items: center;
  gap: 28px;
}
.einvoice-hero-icon {
  width: 72px;
  height: 72px;
  background: var(--clr-primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.einvoice-hero-text h3 {
  font-size: 20px;
  font-weight: 800;
  color: var(--clr-primary);
  margin-bottom: 8px;
}
.einvoice-hero-text p {
  font-size: 14px;
  color: #555;
  line-height: 1.7;
}
.einvoice-features {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 14px;
  margin-bottom: 28px;
}
.feature-card {
  background: var(--clr-white);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  padding: 18px 16px;
  text-align: center;
}
.feature-card .fc-icon {
  font-size: 28px;
  margin-bottom: 10px;
  line-height: 1;
}
.feature-card .fc-title {
  font-size: 14px;
  font-weight: 700;
  color: var(--clr-primary);
  margin-bottom: 6px;
}
.feature-card .fc-desc { font-size: 12.5px; color: var(--clr-text-sub); line-height: 1.6; }
.einvoice-action {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
  padding: 32px;
  background: var(--clr-bg);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  text-align: center;
}
.einvoice-action p { font-size: 14px; color: var(--clr-text-sub); margin-bottom: 4px; }
.btn-einvoice {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 36px;
  background: var(--clr-primary);
  color: #fff;
  font-size: 16px;
  font-weight: 700;
  border-radius: var(--radius);
  text-decoration: none;
  transition: background var(--ease);
}
.btn-einvoice:hover { background: var(--clr-primary-dk); }
.einvoice-notice {
  margin-top: 20px;
  font-size: 12.5px;
  color: var(--clr-text-sub);
  line-height: 1.8;
}
.einvoice-notice li { list-style: disc; margin-left: 18px; }
@media (max-width: 600px) {
  .einvoice-hero { flex-direction: column; gap: 16px; padding: 20px; }
  .einvoice-features { grid-template-columns: 1fr; }
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">전자송품장</h2>

    <!-- 소개 -->
    <div class="einvoice-hero">
      <div class="einvoice-hero-icon">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
          <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
          <polyline points="10 9 9 9 8 9"/>
        </svg>
      </div>
      <div class="einvoice-hero-text">
        <h3>전자송품장 시스템</h3>
        <p>
          대전청과(주)의 전자송품장 시스템을 통해 온라인으로 편리하게<br>
          출하 신청 및 경매 결과를 확인하실 수 있습니다.
          종이 송품장 없이 스마트하게 농산물을 출하하세요.
        </p>
      </div>
    </div>

    <!-- 주요 기능 -->
    <div class="einvoice-features">
      <div class="feature-card">
        <div class="fc-icon">📝</div>
        <div class="fc-title">온라인 출하 신청</div>
        <div class="fc-desc">PC·모바일에서 언제든지 출하 신청이 가능합니다.</div>
      </div>
      <div class="feature-card">
        <div class="fc-icon">📊</div>
        <div class="fc-title">실시간 경매 결과</div>
        <div class="fc-desc">경매 즉시 낙찰 가격과 결과를 확인할 수 있습니다.</div>
      </div>
      <div class="feature-card">
        <div class="fc-icon">💳</div>
        <div class="fc-title">정산 내역 조회</div>
        <div class="fc-desc">출하 이력과 정산 내역을 한눈에 조회하세요.</div>
      </div>
    </div>

    <!-- 이용 안내 -->
    <div class="einvoice-action">
      <p>전자송품장 시스템 이용을 위해 사전 회원가입이 필요합니다.</p>
      <p style="font-size:13px;color:#999">신규 이용 문의: 042-610-3400 (경매운영팀)</p>
      <a href="#" class="btn-einvoice" target="_blank" rel="noopener"
         onclick="alert('전자송품장 시스템 URL을 설정해주세요.'); return false;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
          <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
        </svg>
        전자송품장 바로가기
      </a>
      <ul class="einvoice-notice">
        <li>최초 이용 시 담당자를 통해 계정을 발급받으신 후 이용 가능합니다.</li>
        <li>아이디·비밀번호 분실 시 경매운영팀(042-610-3400)으로 문의해 주세요.</li>
        <li>본 시스템은 Chrome, Edge 최신 버전에 최적화되어 있습니다.</li>
      </ul>
    </div>

  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
