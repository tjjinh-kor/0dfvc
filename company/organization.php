<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'organization');
require_once dirname(__DIR__) . '/common/header.php';
?>

<style>
/* 조직도 레이아웃 */
.org-chart {
  overflow-x: auto;
  padding-bottom: 8px;
}
.org-chart-inner {
  min-width: 700px;
}

/* 공통 박스 */
.org-box {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  border-radius: var(--radius);
  font-size: 14px;
  font-weight: 600;
  line-height: 1.4;
  white-space: nowrap;
  padding: 10px 18px;
}
.org-box-ceo {
  background: var(--clr-primary);
  color: #fff;
  font-size: 16px;
  font-weight: 800;
  padding: 14px 40px;
  border-radius: 4px;
}
.org-box-dept {
  background: var(--clr-primary-dk);
  color: #fff;
  padding: 10px 16px;
  min-width: 110px;
}
.org-box-team {
  background: var(--clr-white);
  color: var(--clr-primary);
  border: 1.5px solid var(--clr-primary);
  padding: 7px 12px;
  font-size: 13px;
  font-weight: 500;
  min-width: 100px;
}
.org-box-audit {
  background: var(--clr-accent);
  color: #fff;
  padding: 10px 16px;
}

/* 수직선 */
.org-vline {
  width: 2px;
  height: 28px;
  background: #bbb;
  margin: 0 auto;
}
/* 수평선 */
.org-hline {
  border-top: 2px solid #bbb;
  margin: 0 auto;
}

/* 레벨 행 */
.org-row {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  gap: 0;
}

/* 상단: CEO + 감사 나란히 */
.org-top-row {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 24px;
}

/* 부서 컬럼 */
.org-col {
  display: flex;
  flex-direction: column;
  align-items: center;
}
.org-col-gap { flex: 1; min-width: 20px; }

/* 부서 하위 팀 목록 */
.org-teams {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  margin-top: 0;
}

/* 부서별 컬럼 wrapper — 가로 연결선 */
.org-dept-row {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  position: relative;
}
.org-dept-col {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 0 16px;
  position: relative;
}
/* 각 부서 컬럼 위에 수직선 */
.org-dept-col::before {
  content: '';
  display: block;
  width: 2px;
  height: 24px;
  background: #bbb;
}
/* 부서-팀 연결 수직선 */
.org-dept-col .org-vline { height: 16px; }
/* 부서 박스와 팀 사이 연결 */
.org-dept-inner {
  display: flex;
  flex-direction: column;
  align-items: center;
}
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">조직도</h2>

    <div class="org-chart">
      <div class="org-chart-inner">

        <!-- 대표이사 + 감사 -->
        <div style="display:flex; flex-direction:column; align-items:center;">
          <div class="org-top-row">
            <div style="display:flex; flex-direction:column; align-items:center; gap:0;">
              <div class="org-box org-box-audit">감사</div>
            </div>
            <div style="display:flex; flex-direction:column; align-items:center;">
              <div class="org-box org-box-ceo">대표이사</div>
            </div>
          </div>

          <!-- 대표이사 아래 수직선 -->
          <div class="org-vline" style="height:28px;"></div>

          <!-- 수평 연결선 -->
          <div style="width:70%; border-top:2px solid #bbb;"></div>

          <!-- 4개 부서 컬럼 -->
          <div class="org-dept-row" style="width:100%; justify-content:center;">

            <!-- 경영지원본부 -->
            <div class="org-dept-col">
              <div class="org-dept-inner">
                <div class="org-box org-box-dept">경영지원본부</div>
                <div class="org-vline" style="height:14px;"></div>
                <div class="org-teams">
                  <div class="org-box org-box-team">경영기획팀</div>
                  <div class="org-box org-box-team">재무회계팀</div>
                  <div class="org-box org-box-team">총무인사팀</div>
                </div>
              </div>
            </div>

            <!-- 영업본부 -->
            <div class="org-dept-col">
              <div class="org-dept-inner">
                <div class="org-box org-box-dept">영업본부</div>
                <div class="org-vline" style="height:14px;"></div>
                <div class="org-teams">
                  <div class="org-box org-box-team">청과영업1팀</div>
                  <div class="org-box org-box-team">청과영업2팀</div>
                  <div class="org-box org-box-team">온라인유통팀</div>
                </div>
              </div>
            </div>

            <!-- 경매사업본부 -->
            <div class="org-dept-col">
              <div class="org-dept-inner">
                <div class="org-box org-box-dept">경매사업본부</div>
                <div class="org-vline" style="height:14px;"></div>
                <div class="org-teams">
                  <div class="org-box org-box-team">경매운영팀</div>
                  <div class="org-box org-box-team">시장관리팀</div>
                  <div class="org-box org-box-team">전산정보팀</div>
                </div>
              </div>
            </div>

            <!-- 사회공헌팀 -->
            <div class="org-dept-col">
              <div class="org-dept-inner">
                <div class="org-box org-box-dept" style="min-width:110px;">사회공헌팀</div>
                <div class="org-vline" style="height:14px;"></div>
                <div class="org-teams">
                  <div class="org-box org-box-team">홍보기획팀</div>
                  <div class="org-box org-box-team">봉사활동팀</div>
                </div>
              </div>
            </div>

          </div><!-- /.org-dept-row -->
        </div>

      </div><!-- /.org-chart-inner -->
    </div><!-- /.org-chart -->

    <p style="margin-top:28px; font-size:13px; color:var(--clr-text-sub); text-align:center;">
      ※ 조직 구성은 회사 내부 사정에 따라 변경될 수 있습니다.
    </p>

  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
