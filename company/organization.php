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

    <div class="org-tree">
      <div class="org-tree-node">

        <!-- ① 최상위: 감사(좌측) + 대표이사(중앙) -->
        <div class="org-ceo-row">
          <!-- 감사: 우측 정렬 → CEO 좌측에 붙음 -->
          <div class="org-ceo-left">
            <div class="org-box org-box-audit" style="border-radius:50px;">감사</div>
            <div style="width:44px; height:2px; background:#ccc; flex-shrink:0;"></div>
          </div>
          <!-- 대표이사: 그리드 중앙 auto 컬럼 -->
          <div class="org-box org-box-ceo">대표이사</div>
          <!-- 우측 빈 셀: CEO를 수학적 중앙에 고정 -->
          <div></div>
        </div>

        <!-- 대표이사 → 부서 수직선 -->
        <div class="org-vline" style="height:28px;"></div>

        <!-- ② 하위 부서 3개: 수평 연결선 + 드롭 수직선 자동 생성 -->
        <div class="org-branch org-cols-3">

          <!-- 과일부 -->
          <div class="org-branch-col">
            <div class="org-box org-box-dept">과일부</div>
          </div>

          <!-- 채소부 -->
          <div class="org-branch-col">
            <div class="org-box org-box-dept">채소부</div>
          </div>

          <!-- 관리부 + 하위팀 -->
          <div class="org-branch-col">
            <div class="org-box org-box-dept">관리부</div>
            <div class="org-vline" style="height:14px;"></div>
            <div class="org-teams">
              <div class="org-box org-box-team">총무부</div>
              <div class="org-box org-box-team">경리부</div>
              <div class="org-box org-box-team">전산실</div>
            </div>
          </div>

        </div>

      </div>
    </div><!-- /.org-tree -->

    <p style="margin-top:28px; font-size:13px; color:var(--clr-text-sub); text-align:center;">
      ※ 조직 구성은 회사 내부 사정에 따라 변경될 수 있습니다.
    </p>

  </div>
</div>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
