<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('distribution', 'online-market');
require_once dirname(__DIR__) . '/common/header.php';
?>
<style>
.om-hero {
  background: linear-gradient(135deg, #1a5c2a 0%, #2e7d32 100%);
  border-radius: var(--radius);
  padding: 36px 40px;
  margin-bottom: 28px;
  color: #fff;
  display: flex;
  align-items: center;
  gap: 32px;
  position: relative;
  overflow: hidden;
}
.om-hero::after {
  content: '';
  position: absolute;
  right: -30px; bottom: -30px;
  width: 160px; height: 160px;
  border-radius: 50%;
  background: rgba(255,255,255,.07);
}
.om-hero-icon {
  width: 80px; height: 80px;
  background: rgba(255,255,255,.15);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.om-hero-text h3 { font-size: 22px; font-weight: 800; margin-bottom: 10px; }
.om-hero-text p  { font-size: 14px; opacity: .85; line-height: 1.7; }

.om-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  margin-bottom: 28px;
}
.om-card {
  background: var(--clr-white);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  padding: 20px;
}
.om-card-head {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 15px;
  font-weight: 700;
  color: var(--clr-primary);
  margin-bottom: 12px;
  padding-bottom: 10px;
  border-bottom: 1px solid var(--clr-border);
}
.om-card ul { list-style: none; }
.om-card ul li {
  font-size: 13.5px;
  color: #555;
  padding: 5px 0;
  border-bottom: 1px dashed #f0f0f0;
  display: flex;
  align-items: flex-start;
  gap: 6px;
  line-height: 1.6;
}
.om-card ul li:last-child { border-bottom: none; }
.om-card ul li::before { content: '•'; color: var(--clr-primary); flex-shrink: 0; margin-top: 1px; }

.om-action {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
  padding: 36px;
  background: var(--clr-bg);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  text-align: center;
}
.om-action .om-badge {
  display: inline-block;
  padding: 4px 12px;
  background: var(--clr-accent);
  color: #fff;
  font-size: 12px;
  font-weight: 700;
  border-radius: 12px;
}
.om-action h4 { font-size: 18px; font-weight: 800; color: var(--clr-primary); }
.om-action p  { font-size: 14px; color: var(--clr-text-sub); }
.btn-online-market {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 36px;
  background: var(--clr-accent);
  color: #fff;
  font-size: 16px;
  font-weight: 700;
  border-radius: var(--radius);
  text-decoration: none;
  transition: background var(--ease), transform var(--ease);
}
.btn-online-market:hover { background: #d4890f; transform: translateY(-1px); }
.om-note { margin-top: 6px; font-size: 12.5px; color: #bbb; }
@media (max-width: 600px) {
  .om-hero { flex-direction: column; gap: 16px; padding: 22px; }
  .om-grid { grid-template-columns: 1fr; }
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">온라인도매시장</h2>

    <!-- 소개 배너 -->
    <div class="om-hero">
      <div class="om-hero-icon">
        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round">
          <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
      </div>
      <div class="om-hero-text">
        <h3>대전청과 온라인도매시장</h3>
        <p>
          장소의 제약 없이 PC·모바일에서 신선한 농산물을 도매가로 거래하세요.<br>
          대전청과(주)가 운영하는 온라인 플랫폼으로 산지 직거래 가격을 제공합니다.
        </p>
      </div>
    </div>

    <!-- 특징 그리드 -->
    <div class="om-grid">
      <div class="om-card">
        <div class="om-card-head">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
          </svg>
          서비스 특징
        </div>
        <ul>
          <li>실시간 경매 시세 연동 도매가 제공</li>
          <li>산지 농가와 구매자 직거래 지원</li>
          <li>당일 주문 → 새벽 배송 시스템</li>
          <li>품질보증 및 반품 정책 운영</li>
        </ul>
      </div>
      <div class="om-card">
        <div class="om-card-head">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
            <line x1="1" y1="10" x2="23" y2="10"/>
          </svg>
          이용 안내
        </div>
        <ul>
          <li>가입 대상: 중도매인, 소매업자, 법인 사업자</li>
          <li>주문 가능 시간: 24시간 (배송은 새벽 4~7시)</li>
          <li>최소 주문 금액: 50,000원 이상</li>
          <li>결제 방법: 계좌이체, 법인카드</li>
        </ul>
      </div>
    </div>

    <!-- 이동 버튼 -->
    <div class="om-action">
      <span class="om-badge">NEW 2024</span>
      <h4>온라인도매시장 바로가기</h4>
      <p>회원가입 후 다양한 산지 농산물을 도매가로 구매하실 수 있습니다.</p>
      <a href="#" class="btn-online-market" target="_blank" rel="noopener"
         onclick="alert('온라인도매시장 URL을 설정해주세요.'); return false;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
          <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
        </svg>
        온라인도매시장 입장
      </a>
      <p class="om-note">이용 문의: 042-610-3400 (온라인유통팀)</p>
    </div>

  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
