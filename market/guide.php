<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'guide');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/market.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">도매시장안내</h2>

    <div class="tab-wrap guide-tab-wrap">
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
        <p class="mfunc-section-title">도매시장의 주요기능</p>
        <div class="mfunc-grid">

          <div class="mfunc-card">
            <div class="mfunc-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
            </div>
            <div class="mfunc-body">
              <div class="mfunc-title">공정한 거래 기능</div>
              <ul class="mfunc-list">
                <li>전자경매를 통한 공정한 가격 결정</li>
                <li>생산자와 구매자 간 신뢰 있는 거래 환경 제공</li>
                <li>투명한 유통 질서 유지</li>
              </ul>
            </div>
          </div>

          <div class="mfunc-card">
            <div class="mfunc-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
              </svg>
            </div>
            <div class="mfunc-body">
              <div class="mfunc-title">신속한 물류 처리 기능</div>
              <ul class="mfunc-list">
                <li>농산물 반입·검품·분산 처리</li>
                <li>신선도 유지 및 빠른 유통 지원</li>
                <li>전국 산지와 소비지를 연결하는 물류 허브 역할</li>
              </ul>
            </div>
          </div>

          <div class="mfunc-card">
            <div class="mfunc-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="2" y1="20" x2="22" y2="20"/>
              </svg>
            </div>
            <div class="mfunc-body">
              <div class="mfunc-title">시장정보 제공 기능</div>
              <ul class="mfunc-list">
                <li>시세 및 거래 정보 제공</li>
                <li>품목별 가격 동향 안내</li>
                <li>생산자와 유통인의 의사결정 지원</li>
              </ul>
            </div>
          </div>

          <div class="mfunc-card">
            <div class="mfunc-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 8C8 10 5.9 16.17 3.82 19.34a1 1 0 0 0 .83 1.57A11 11 0 0 0 21 12c0-1.49-.27-2.91-.76-4.22A10.81 10.81 0 0 0 17 8z"/><line x1="3" y1="21" x2="8.5" y2="15.5"/>
              </svg>
            </div>
            <div class="mfunc-body">
              <div class="mfunc-title">농산물 수급 안정 기능</div>
              <ul class="mfunc-list">
                <li>계절·기상에 따른 물량 조절</li>
                <li>농산물 가격 안정화 지원</li>
                <li>안정적인 공급 체계 유지</li>
              </ul>
            </div>
          </div>

        </div>
      </div>

      <!-- ── 탭2: 가격결정방식 ── -->
      <div class="tab-panel" data-tab="pricing">

        <div class="pricing-intro">
          <div class="pricing-intro-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 8C8 10 5.9 16.17 3.82 19.34a1 1 0 0 0 .83 1.57A11 11 0 0 0 21 12c0-1.49-.27-2.91-.76-4.22A10.81 10.81 0 0 0 17 8z"/>
              <line x1="3" y1="21" x2="8.5" y2="15.5"/>
            </svg>
          </div>
          <p>대전청과(주)는 <strong>경매 또는 정가·수의매매의 거래방식을</strong> 운영하며
            공정하고 안정적인 거래 환경을 제공하고 있습니다.</p>
        </div>

        <p class="mfunc-section-title">가격결정방식</p>

        <div class="pricing-grid">

          <div class="pricing-card">
            <div class="pricing-header">
              <div class="pricing-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
                </svg>
              </div>
              <div class="pricing-title">경매</div>
            </div>
            <ul class="pricing-list">
              <li>다수의 중도매인과 매매참가인이 공개적으로 가격을 제시</li>
              <li>가장 높은 가격을 제시한 구매자에게 낙찰</li>
              <li>수요와 공급에 따라 공정하고 투명하게 가격 형성</li>
            </ul>
            <p class="pricing-desc">출하자가 출하한 농산물을 도매시장법인이 경매에 부치고, 구매자들이 가격을 제시하여 최고 가격을 제시한 구매자에게 판매되는 방식입니다.</p>
          </div>

          <div class="pricing-card">
            <div class="pricing-header">
              <div class="pricing-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>
                </svg>
              </div>
              <div class="pricing-title">정가·수의매매</div>
            </div>
            <ul class="pricing-list">
              <li>출하자가 사전에 판매예정가격 제시 또는 협의 거래</li>
              <li>시장 상황과 농산물 특성에 따라 운영</li>
              <li>가격·물량 등 거래 조건을 협의하여 거래 성립</li>
            </ul>
            <p class="pricing-desc">출하 농산물의 특성, 수급 상황, 구매 조건 등을 고려하여 가격과 물량을 협의해 거래하는 방식으로, 시장 상황에 따라 정가매매 또는 수의매매 형태로 운영됩니다.</p>
          </div>

        </div>

        <p class="pricing-footnote">※ 시장 상황 및 농산물의 특성에 따라 위 방식이 적절히 운영될 수 있습니다.</p>
      </div>

      <!-- ── 탭3: 거래체계도 ── -->
      <div class="tab-panel" data-tab="flowchart">
        <p class="panel-intro">
          농산물은 생산지에서 최종 소비자에게 전달되기까지 아래 유통 단계를 거칩니다.
        </p>

        <div class="tc-outer">
          <div class="tc-diagram">

            <!-- Col 1: 생산·공급자 -->
            <div class="tc-col tc-col-supply">
              <div class="tc-node">생산출하자<span class="tc-sub">(단체)</span></div>
              <div class="tc-v-arr" aria-hidden="true"></div>
              <div class="tc-node">산지유통인</div>
            </div>

            <!-- Arrow → -->
            <div class="tc-h-arr" aria-hidden="true"></div>

            <!-- Col 2: 도매시장 zone -->
            <div class="tc-market">
              <div class="tc-market-inner">
                <div class="tc-node tc-node-corp">도매시장<br>법인</div>
                <div class="tc-fork" aria-hidden="true">
                  <span></span>
                  <span></span>
                </div>
                <div class="tc-market-col">
                  <div class="tc-node">중도매인</div>
                  <div class="tc-node">매매참가인</div>
                </div>
              </div>
              <div class="tc-market-badge">도매시장</div>
            </div>

            <!-- Exit arrows → (dual) -->
            <div class="tc-fork tc-fork-exit" aria-hidden="true">
              <span></span>
              <span></span>
            </div>

            <!-- Col 3: 유통상 -->
            <div class="tc-col tc-col-dist">
              <div class="tc-node">소매상</div>
              <div class="tc-node">직판상인</div>
            </div>

            <!-- Arrow → -->
            <div class="tc-h-arr" aria-hidden="true"></div>

            <!-- Col 4: 소비자 -->
            <div class="tc-node tc-node-consumer">소비자</div>

          </div>
        </div>

        <div class="flow-note">
          <ul>
            <li>도매법인(대전청과)은 생산자로부터 농산물을 위탁받아 경매를 진행하며, 낙찰 대금에서 수수료를 공제 후 정산합니다.</li>
            <li>중도매인은 낙찰받은 물량을 소매상·음식점·급식업체 등에 공급합니다.</li>
            <li>생산 출하자는 도매시장 정산 시스템을 통해 보다 안전하고 안정적인 거래를 진행할 수 있습니다.</li>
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
              <div class="step-desc">전자송품장 시스템 또는 전화로 품목·수량·등급·산지를 사전에 신고합니다. 신고를 통해 경매 순서 및 인도장 위치를 사전 배정받을 수 있습니다.<br><strong>문의: 042-622-7750 </strong></div>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">2</div>
            <div>
              <div class="step-title">농산물 반입</div>
              <div class="step-desc">경매 시작 최소 1~2시간 전(보통 23:00~00:30)에 경매장 내 지정 경매장으로 농산물을 반입합니다. 차량은 하역장을 이용해 주세요.</div>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">3</div>
            <div>
              <div class="step-title">검수 및 등급 확인</div>
              <div class="step-desc">경매사가 반입된 농산물의 품질·등급·규격을 검수하고 경매 번호(원표 번호)를 부여합니다. 이 단계에서 부적합 판정 시 반품 처리될 수 있습니다.</div>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">4</div>
            <div>
              <div class="step-title">경매 진행</div>
              <div class="step-desc">채소는 새벽 01:00 ~ 시작 / 과일은 새벽 04:30 ~ 시작. 경매사가 품목을 호창하면 중도매인들이 RF응찰기 또는 모바일 응찰기로 가격을 제시하며, 최고가 응찰자에게 낙찰됩니다.</div>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">5</div>
            <div>
              <div class="step-title">대금 정산</div>
              <div class="step-desc">낙찰 대금에서 도매법인 수수료 및 기타공제 금액을 공제한 금액이 출하처 또는 생산자 계좌로 당일 지급됩니다.</div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /.tab-wrap -->
  </div>
</div>

<script src="<?= BASE_PATH ?>/assets/js/tab.js"></script>
<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
