<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('company', 'organization');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/company.css">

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
