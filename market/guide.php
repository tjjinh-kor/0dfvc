<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'guide');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
/* ── 기능 카드 (탭1) ─────────────────────── */
.func-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
  margin-top: 12px;
}
.func-card {
  display: flex;
  gap: 18px;
  align-items: flex-start;
  padding: 22px 20px;
  background: var(--clr-white);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  border-left: 4px solid var(--clr-primary);
}
.func-icon {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: var(--clr-primary-lt);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.func-title {
  font-size: 15px;
  font-weight: 700;
  color: var(--clr-primary);
  margin-bottom: 6px;
}
.func-desc { font-size: 13.5px; color: #555; line-height: 1.7; }

/* ── 가격결정방식 (탭2) ──────────────────── */
.pricing-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 24px;
}
.pricing-card {
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  overflow: hidden;
}
.pricing-card-head {
  padding: 14px 18px;
  font-size: 15px;
  font-weight: 700;
  color: #fff;
  background: var(--clr-primary);
  display: flex;
  align-items: center;
  gap: 8px;
}
.pricing-card-head.accent { background: var(--clr-accent); }
.pricing-card-body { padding: 16px 18px; font-size: 13.5px; color: #555; line-height: 1.8; }
.pricing-steps {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-top: 10px;
}
.pricing-step {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}
.pricing-step-num {
  width: 22px;
  height: 22px;
  border-radius: 50%;
  background: var(--clr-primary);
  color: #fff;
  font-size: 11px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  margin-top: 1px;
}
.pricing-step-text { font-size: 13.5px; color: #444; line-height: 1.6; }

/* ── 거래체계도 (탭3) ────────────────────── */
.flow-section-label {
  font-size: 13px;
  font-weight: 700;
  color: var(--clr-text-sub);
  margin-bottom: 20px;
  text-align: center;
}
.flow-chart {
  display: flex;
  align-items: stretch;
  justify-content: center;
  flex-wrap: nowrap;
  gap: 0;
  overflow-x: auto;
  padding: 8px 0 16px;
}
.flow-node {
  display: flex;
  flex-direction: column;
  align-items: center;
  min-width: 100px;
}
.flow-box {
  padding: 14px 16px;
  border: 2px solid var(--clr-primary);
  border-radius: var(--radius);
  text-align: center;
  font-size: 13.5px;
  font-weight: 700;
  color: var(--clr-primary);
  background: var(--clr-primary-lt);
  line-height: 1.4;
  white-space: nowrap;
}
.flow-box.flow-highlight {
  background: var(--clr-primary);
  color: #fff;
  border-color: var(--clr-primary-dk);
  font-size: 14px;
}
.flow-sub {
  margin-top: 6px;
  font-size: 11.5px;
  color: var(--clr-text-sub);
  text-align: center;
}
.flow-arrow {
  display: flex;
  align-items: center;
  padding: 0 6px;
  color: var(--clr-primary);
  font-size: 20px;
  line-height: 1;
  flex-shrink: 0;
  margin-bottom: 24px; /* align with flow-box top */
}
.flow-note {
  margin-top: 20px;
  padding: 14px 18px;
  background: var(--clr-bg);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  font-size: 13px;
  color: var(--clr-text-sub);
  line-height: 1.8;
}
.flow-note ul { padding-left: 18px; list-style: disc; }

/* ── 출하방법 스텝 (탭4) ─────────────────── */
.step-list { display: flex; flex-direction: column; gap: 12px; }
.step-item {
  display: flex;
  gap: 16px;
  align-items: flex-start;
  padding: 18px 20px;
  background: var(--clr-white);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  position: relative;
}
.step-num {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: var(--clr-primary);
  color: #fff;
  font-size: 15px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.step-title { font-size: 15px; font-weight: 700; color: var(--clr-primary); margin-bottom: 5px; }
.step-desc  { font-size: 13.5px; color: #555; line-height: 1.7; }

.panel-intro {
  font-size: 14px;
  color: var(--clr-text-sub);
  line-height: 1.8;
  padding: 14px 18px;
  background: var(--clr-primary-lt);
  border-left: 4px solid var(--clr-primary);
  border-radius: 0 var(--radius) var(--radius) 0;
  margin-bottom: 20px;
}

@media (max-width: 768px) {
  .func-grid    { grid-template-columns: 1fr; }
  .pricing-grid { grid-template-columns: 1fr; }
}
@media (max-width: 480px) {
  .flow-chart { justify-content: flex-start; }
  .flow-box   { min-width: 80px; font-size: 12px; padding: 10px 10px; }
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">도매시장안내</h2>

    <div class="tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="function">도매시장의 기능</button></li>
        <li><button class="tab-btn" data-tab="pricing">가격결정방식</button></li>
        <li><button class="tab-btn" data-tab="flowchart">거래체계도</button></li>
        <li><button class="tab-btn" data-tab="shipping">출하방법</button></li>
      </ul>

      <!-- ── 탭1: 도매시장의 기능 ── -->
      <div class="tab-panel is-active" data-tab="function">
        <p class="panel-intro">
          농수산물도매시장은 생산자와 소비자 사이에서 공정한 가격을 형성하고, 산지에서 집하된 농산물을
          소비지로 신속하게 분산시키는 핵심 유통 기관입니다.
        </p>
        <div class="func-grid">
          <div class="func-card">
            <div class="func-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
              </svg>
            </div>
            <div>
              <div class="func-title">가격 형성 기능</div>
              <div class="func-desc">
                공개 경쟁 경매를 통해 그날의 수요와 공급을 반영한 공정하고 투명한 가격이 결정됩니다.
                생산자와 구매자 모두 납득할 수 있는 시장 가격을 형성합니다.
              </div>
            </div>
          </div>
          <div class="func-card">
            <div class="func-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="2">
                <polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/>
                <polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>
              </svg>
            </div>
            <div>
              <div class="func-title">수집·분산 기능</div>
              <div class="func-desc">
                전국 각지의 산지 농가에서 생산된 농산물을 한 곳에 집하하고, 경매 후 중도매인을 통해
                대전 및 충청권 소비지로 신속하게 분산·공급합니다.
              </div>
            </div>
          </div>
          <div class="func-card">
            <div class="func-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="2">
                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                <line x1="1" y1="10" x2="23" y2="10"/>
              </svg>
            </div>
            <div>
              <div class="func-title">대금 결제 기능</div>
              <div class="func-desc">
                도매법인이 구매 대금 지급을 보증함으로써 생산자는 안전하게 대금을 수령할 수 있습니다.
                경매 완료 후 신속한 정산 시스템으로 자금 흐름을 원활하게 합니다.
              </div>
            </div>
          </div>
          <div class="func-card">
            <div class="func-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="2">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
              </svg>
            </div>
            <div>
              <div class="func-title">정보 제공 기능</div>
              <div class="func-desc">
                매일 갱신되는 시세·반입량·경매 결과 등 유통 정보를 생산자·구매자에게 공개함으로써
                합리적인 출하 및 구매 결정을 지원합니다.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── 탭2: 가격결정방식 ── -->
      <div class="tab-panel" data-tab="pricing">
        <p class="panel-intro">
          대전청과(주)는 <strong>경매(공개 입찰)</strong>를 원칙으로 가격을 결정합니다.
          시장 상황에 따라 정가매매 방식을 보완적으로 운영합니다.
        </p>
        <div class="pricing-grid">
          <div class="pricing-card">
            <div class="pricing-card-head">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"><polyline points="22 4 12 14.01 9 11.01"/><path d="M20 21H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4"/></svg>
              경매 (주요 방식)
            </div>
            <div class="pricing-card-body">
              <p>경쟁 입찰을 통해 최고가를 제시한 중도매인에게 낙찰되는 방식입니다. 수요와 공급을 반영한 가장 공정한 가격 결정 방법입니다.</p>
              <div class="pricing-steps">
                <div class="pricing-step"><div class="pricing-step-num">1</div><div class="pricing-step-text">경매사가 품목·등급·수량 등을 확인하여 경매 개시</div></div>
                <div class="pricing-step"><div class="pricing-step-num">2</div><div class="pricing-step-text">중도매인들이 동시에 단말기 또는 구두로 입찰</div></div>
                <div class="pricing-step"><div class="pricing-step-num">3</div><div class="pricing-step-text">최고가 입찰자에게 낙찰 선언</div></div>
                <div class="pricing-step"><div class="pricing-step-num">4</div><div class="pricing-step-text">전자시스템으로 즉시 결과 전송 및 인도</div></div>
              </div>
            </div>
          </div>
          <div class="pricing-card">
            <div class="pricing-card-head accent">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
              정가매매 (보완 방식)
            </div>
            <div class="pricing-card-body">
              <p>도매법인과 중도매인이 협의하여 사전에 가격을 결정하는 방식입니다. 규격화된 품목이나 계약 물량에 적용됩니다.</p>
              <div class="pricing-steps">
                <div class="pricing-step"><div class="pricing-step-num" style="background:var(--clr-accent)">1</div><div class="pricing-step-text">산지와 도매법인 간 사전 계약 또는 협의</div></div>
                <div class="pricing-step"><div class="pricing-step-num" style="background:var(--clr-accent)">2</div><div class="pricing-step-text">협의된 가격으로 물량 확정 및 인도</div></div>
                <div class="pricing-step"><div class="pricing-step-num" style="background:var(--clr-accent)">3</div><div class="pricing-step-text">결과 공시 및 대금 정산</div></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── 탭3: 거래체계도 ── -->
      <div class="tab-panel" data-tab="flowchart">
        <p class="panel-intro">
          농산물은 생산지에서 최종 소비자에게 전달되기까지 아래 유통 단계를 거칩니다.
        </p>

        <div class="flow-chart">
          <div class="flow-node">
            <div class="flow-box">생산자<br>(농가)</div>
            <div class="flow-sub">산지 출하</div>
          </div>
          <div class="flow-arrow">›</div>
          <div class="flow-node">
            <div class="flow-box">산지<br>유통인</div>
            <div class="flow-sub">수집·집하</div>
          </div>
          <div class="flow-arrow">›</div>
          <div class="flow-node">
            <div class="flow-box flow-highlight">대전청과<br>(도매법인)</div>
            <div class="flow-sub">공개 경매</div>
          </div>
          <div class="flow-arrow">›</div>
          <div class="flow-node">
            <div class="flow-box">중도매인</div>
            <div class="flow-sub">도소매 판매</div>
          </div>
          <div class="flow-arrow">›</div>
          <div class="flow-node">
            <div class="flow-box">소매상·<br>음식점</div>
            <div class="flow-sub">최종 유통</div>
          </div>
          <div class="flow-arrow">›</div>
          <div class="flow-node">
            <div class="flow-box">소비자</div>
            <div class="flow-sub">구매·소비</div>
          </div>
        </div>

        <div class="flow-note">
          <ul>
            <li>도매법인(대전청과)은 생산자로부터 농산물을 위탁받아 경매를 진행하며, 낙찰 대금에서 수수료를 공제 후 정산합니다.</li>
            <li>중도매인은 낙찰받은 물량을 소매상·음식점·급식업체 등에 공급합니다.</li>
            <li>대금 결제 보증 기능으로 생산자는 안전하게 출하할 수 있습니다.</li>
          </ul>
        </div>
      </div>

      <!-- ── 탭4: 출하방법 ── -->
      <div class="tab-panel" data-tab="shipping">
        <p class="panel-intro">
          대전청과(주)에 농산물을 출하하시려면 아래 절차에 따라 진행하시기 바랍니다.
          사전 출하 신청 시 보다 원활한 경매 진행이 가능합니다.
        </p>
        <div class="step-list">
          <div class="step-item">
            <div class="step-num">1</div>
            <div>
              <div class="step-title">출하 신청</div>
              <div class="step-desc">전자송품장 시스템 또는 전화로 품목·수량·등급·산지를 사전에 신고합니다. 신고를 통해 경매 순서 및 인도장 위치를 사전 배정받을 수 있습니다.<br><strong>문의: 042-610-3400 (경매운영팀)</strong></div>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">2</div>
            <div>
              <div class="step-title">농산물 반입</div>
              <div class="step-desc">경매 시작 1~2시간 전(보통 새벽 00:00~01:00)에 경매장 내 지정 인도장으로 농산물을 반입합니다. 차량은 하역장을 이용해 주세요.</div>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">3</div>
            <div>
              <div class="step-title">검수 및 등급 확인</div>
              <div class="step-desc">경매사가 반입된 농산물의 품질·등급·규격을 검수하고 경매 번호(로트 번호)를 부여합니다. 이 단계에서 부적합 판정 시 반품 처리될 수 있습니다.</div>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">4</div>
            <div>
              <div class="step-title">경매 진행</div>
              <div class="step-desc">새벽 02:00 ~ 시작. 경매사가 품목을 호창하면 중도매인들이 전자입찰기 또는 구두로 가격을 제시하며, 최고가 제시자에게 낙찰됩니다.</div>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">5</div>
            <div>
              <div class="step-title">대금 정산</div>
              <div class="step-desc">낙찰 대금에서 도매법인 수수료(거래금액의 약 4~7%)를 공제한 금액이 산지유통인 또는 생산자 계좌로 익일 지급됩니다.</div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /.tab-wrap -->
  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/tab.js"></script>
<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
