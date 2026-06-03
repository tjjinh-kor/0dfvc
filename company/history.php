<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'history');
require_once dirname(__DIR__) . '/common/header.php';
?>

<style>
.timeline {
  position: relative;
  padding-left: 120px;
}
.timeline::before {
  content: '';
  position: absolute;
  left: 88px;
  top: 8px;
  bottom: 0;
  width: 2px;
  background: linear-gradient(to bottom, var(--clr-primary), #c8e6c9);
}
.tl-group {
  position: relative;
  margin-bottom: 36px;
}
.tl-year {
  position: absolute;
  left: -120px;
  width: 80px;
  text-align: right;
  font-size: 16px;
  font-weight: 800;
  color: var(--clr-primary);
  padding-top: 3px;
}
.tl-body {
  position: relative;
  padding-left: 32px;
}
.tl-dot {
  position: absolute;
  left: -8px;
  top: 4px;
  width: 16px;
  height: 16px;
  border-radius: 50%;
  background: var(--clr-primary);
  border: 3px solid #fff;
  box-shadow: 0 0 0 2px var(--clr-primary);
  z-index: 1;
}
.tl-events { list-style: none; }
.tl-events li {
  padding: 9px 16px;
  margin-bottom: 6px;
  background: #f9fcf9;
  border-left: 3px solid var(--clr-primary-lt);
  font-size: 14px;
  color: var(--clr-text);
  line-height: 1.6;
  border-radius: 0 var(--radius) var(--radius) 0;
}
.tl-mon {
  display: inline-block;
  font-size: 12px;
  font-weight: 700;
  color: var(--clr-primary);
  margin-right: 8px;
  min-width: 36px;
}
.tl-founding .tl-year { color: var(--clr-accent); }
.tl-founding .tl-dot {
  background: var(--clr-accent);
  box-shadow: 0 0 0 2px var(--clr-accent);
  width: 20px;
  height: 20px;
  left: -10px;
}
.tl-founding .tl-events li {
  border-left-color: var(--clr-accent);
  background: #fffbf2;
  font-weight: 600;
}
@media (max-width: 768px) {
  .timeline { padding-left: 76px; }
  .timeline::before { left: 50px; }
  .tl-year { left: -76px; width: 46px; font-size: 13px; }
  .tl-body { padding-left: 24px; }
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">연혁</h2>

    <div class="timeline">

      <div class="tl-group">
        <span class="tl-year">2024</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon">09월</span>온라인도매시장 플랫폼 정식 오픈</li>
            <li><span class="tl-mon">04월</span>ISO 9001:2015 품질경영시스템 인증 취득</li>
          </ul>
        </div>
      </div>

      <div class="tl-group">
        <span class="tl-year">2022</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon">11월</span>전자송품장 시스템 도입 · 운영 개시</li>
            <li><span class="tl-mon">03월</span>대전광역시 우수 중소기업 선정</li>
          </ul>
        </div>
      </div>

      <div class="tl-group">
        <span class="tl-year">2020</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon">07월</span>친환경·로컬푸드 전용 코너 신설</li>
            <li><span class="tl-mon">01월</span>전산경매시스템 전면 고도화</li>
          </ul>
        </div>
      </div>

      <div class="tl-group">
        <span class="tl-year">2018</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon">10월</span>실시간 경매 현황 전광판 시스템 구축</li>
            <li><span class="tl-mon">05월</span>사회공헌단 '곰두리봉사단' 창단</li>
          </ul>
        </div>
      </div>

      <div class="tl-group">
        <span class="tl-year">2015</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon">06월</span>사옥 관리동 3층 증축 완공</li>
            <li><span class="tl-mon">02월</span>전국 산지 직거래 네트워크 50개소 달성</li>
          </ul>
        </div>
      </div>

      <div class="tl-group">
        <span class="tl-year">2010</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon">09월</span>주식회사 법인 전환 — 대전청과(주) 출범</li>
            <li><span class="tl-mon">03월</span>연간 거래량 10만 톤 돌파</li>
          </ul>
        </div>
      </div>

      <div class="tl-group">
        <span class="tl-year">2005</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon">08월</span>전자경매 시스템 최초 도입</li>
            <li><span class="tl-mon">04월</span>중부권 농산물 유통 협력 협약 체결</li>
          </ul>
        </div>
      </div>

      <div class="tl-group">
        <span class="tl-year">2000</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon">04월</span>대전농수산물도매시장 현 위치(유성구 도안대로) 이전</li>
          </ul>
        </div>
      </div>

      <div class="tl-group tl-founding">
        <span class="tl-year">1995</span>
        <div class="tl-body">
          <span class="tl-dot"></span>
          <ul class="tl-events">
            <li><span class="tl-mon" style="color:var(--clr-accent);">11월</span>대전청과 창립 — 대전광역시 농수산물도매시장 청과부류 도매법인 출범</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
