<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'greeting');
require_once dirname(__DIR__) . '/common/header.php';
?>

<style>
.greeting-wrap {
  display: flex;
  gap: 48px;
  align-items: flex-start;
}
.greeting-photo {
  width: 220px;
  flex-shrink: 0;
  text-align: center;
}
.greeting-photo-box {
  width: 100%;
  aspect-ratio: 3 / 4;
  background: #eef4ee;
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: #aaa;
  font-size: 13px;
  gap: 12px;
}
.greeting-photo-box svg { opacity: .4; }
.greeting-photo-caption {
  margin-top: 14px;
  font-size: 14px;
  font-weight: 700;
  color: var(--clr-text);
}
.greeting-photo-caption span {
  display: block;
  font-size: 12px;
  font-weight: 400;
  color: var(--clr-text-sub);
  margin-top: 2px;
}
.greeting-text { flex: 1; }
.greeting-text .lead {
  font-size: 20px;
  font-weight: 700;
  color: var(--clr-primary);
  line-height: 1.5;
  margin-bottom: 24px;
  padding-bottom: 20px;
  border-bottom: 1px solid var(--clr-border);
}
.greeting-text p {
  font-size: 15px;
  line-height: 2;
  color: #444;
  margin-bottom: 18px;
}
.greeting-sig {
  margin-top: 36px;
  text-align: right;
  font-size: 15px;
  line-height: 1.8;
  color: var(--clr-text-sub);
}
.greeting-sig strong {
  display: block;
  font-size: 18px;
  font-weight: 800;
  color: var(--clr-primary);
  margin-top: 4px;
}
@media (max-width: 768px) {
  .greeting-wrap { flex-direction: column; gap: 28px; }
  .greeting-photo { width: 160px; }
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">인사말</h2>

    <div class="greeting-wrap">

      <!-- 대표이사 사진 -->
      <div class="greeting-photo">
        <div class="greeting-photo-box">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>
          <span>대표이사 사진</span>
        </div>
        <p class="greeting-photo-caption">
          홍길동 대표이사
          <span>대전청과(주) 대표이사</span>
        </p>
      </div>

      <!-- 인사말 본문 -->
      <div class="greeting-text">
        <p class="lead">
          대전청과(주) 홈페이지를 방문해 주신<br>
          모든 분들께 진심으로 감사의 말씀을 드립니다.
        </p>

        <p>
          대전청과(주)는 1995년 창립 이래 대전광역시 대전농수산물도매시장의
          청과부류 도매법인으로서, 신선하고 안전한 농산물을 공정한 경매를 통해
          유통하는 데 최선을 다해왔습니다. 지난 30여 년간 생산자와 소비자 모두가
          만족할 수 있는 유통 구조를 만들기 위해 끊임없이 노력해 왔습니다.
        </p>

        <p>
          저희 대전청과는 산지 농가와의 긴밀한 협력 네트워크를 바탕으로
          제철 농산물을 안정적으로 공급하며, 전자경매시스템과 전자송품장 도입 등
          선진화된 유통 인프라를 갖추고 있습니다. 공정한 가격 결정과 투명한 거래를
          통해 생산자의 권익을 보호하고, 소비자에게는 합리적인 가격을 제공하는
          것이 저희의 사명입니다.
        </p>

        <p>
          앞으로도 대전청과는 지역 농업의 발전과 지역사회 상생을 위해 사회공헌
          활동을 이어나가며, 더욱 혁신적인 유통 서비스로 여러분 곁에 함께하겠습니다.
          임직원 모두가 한마음으로 최선을 다하겠습니다.
        </p>

        <p>
          고객 여러분의 지속적인 관심과 성원에 깊이 감사드립니다.
        </p>

        <div class="greeting-sig">
          대전청과(주)
          <strong>대표이사 홍길동</strong>
        </div>
      </div>

    </div>
  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
