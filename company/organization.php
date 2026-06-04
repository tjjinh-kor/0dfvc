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

        <!-- ① 대표이사 -->
        <div class="org-box org-box-ceo">대표이사</div>
        <div class="org-vline" style="height:20px;"></div>

        <!-- ② 부사장 (단독 중앙) -->
        <div class="org-box org-box-dept">부사장</div>

        <div class="org-vline" style="height:20px;"></div>

        <!-- ③ 감사(과일부 열) + 이사(관리부 열) — 같은 행, 감사↔중앙 연결선 유지 -->
        <div style="display:flex; width:100%; position:relative; align-items:center; padding:16px 0;">

          <!-- 중앙 세로선 (부사장↔부서 연결) -->
          <div style="position:absolute; left:calc(50% - 1px); top:0; bottom:0; width:2px; background:#ccc;"></div>

          <!-- 감사→중앙 수평 연결선 -->
          <div style="position:absolute; left:calc(100%/6); right:50%; top:calc(50% - 1px); height:2px; background:#ccc;"></div>

          <!-- 과일부 열: 감사 -->
          <div style="flex:1; display:flex; justify-content:center; align-items:center; position:relative; z-index:1;">
            <div class="org-box org-box-audit" style="min-width:110px;">감사</div>
          </div>

          <!-- 채소부 열: 세로선 통과 -->
          <div style="flex:1;"></div>

          <!-- 관리부 열: 이사 -->
          <div style="flex:1; display:flex; justify-content:center; align-items:center; position:relative; z-index:1;">
            <div class="org-box org-box-audit" style="min-width:110px;">이사</div>
          </div>

        </div>

        <div class="org-vline" style="height:20px;"></div>

        <!-- ④ 하위 부서 3개 분기 -->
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
