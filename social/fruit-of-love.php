<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('social', 'fruit-of-love');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/social.css">
<style>
.fol-notice {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 16px 20px;
  background: #fff8e1;
  border: 1px solid #ffe082;
  border-radius: var(--radius);
  margin-bottom: 32px;
  font-size: 13.5px;
  color: #6d4c0a;
  line-height: 1.7;
}
.fol-notice svg { flex-shrink: 0; margin-top: 2px; }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">사랑에열매</h2>

    <!-- 소개 헤더 -->
    <div class="donation-header">
      <div class="donation-header-icon">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
      </div>
      <div class="donation-header-text">
        <strong>사회복지공동모금회 — 사랑의열매</strong>
        <p>
          대전청과(주)는 사회복지공동모금회 대전지역본부(사랑의열매)를 통해 지역사회 취약계층 지원에
          기여하고 있습니다. 아래는 대전청과(주)의 기부 지원 내역입니다.
        </p>
      </div>
    </div>

    <!-- 기부 카드 -->
    <div class="donation-cards">

      <div class="donation-card">
        <div class="donation-card-head">
          <strong>대전광역시 사랑의열매</strong>
          <span>사회복지공동모금회 대전지역본부</span>
        </div>
        <div class="donation-card-body">
          <div class="donation-amount">
            5,000<small>만원</small>
          </div>
          <p class="donation-desc">
            대전 지역 저소득 취약계층 및 복지시설 운영 지원을 위해
            대전광역시 사랑의열매에 기탁했습니다.
          </p>
        </div>
      </div>

      <div class="donation-card">
        <div class="donation-card-head">
          <strong>대덕구청 지역사회 후원</strong>
          <span>대전광역시 대덕구청</span>
        </div>
        <div class="donation-card-body">
          <div class="donation-amount">
            1,000<small>만원</small>
          </div>
          <p class="donation-desc">
            대덕구 지역 복지 소외계층 지원 및 복지시설 운영 활성화를 위해
            대덕구청에 후원금을 전달했습니다.
          </p>
        </div>
      </div>

    </div>

    <!-- 기부 내역 테이블 -->
    <div class="donation-tbl-wrap">
      <table class="donation-tbl">
        <thead>
          <tr>
            <th>기부처</th>
            <th>기부 금액</th>
            <th>사용 목적</th>
            <th>비고</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>대전광역시 사랑의열매<br><small style="color:var(--clr-text-sub);font-size:12px">사회복지공동모금회 대전지역본부</small></td>
            <td class="td-amount">50,000,000원</td>
            <td>저소득 취약계층 생계지원·의료·주거 복지 프로그램 운영</td>
            <td class="td-center">대전광역시 지정 기탁</td>
          </tr>
          <tr>
            <td>대덕구청<br><small style="color:var(--clr-text-sub);font-size:12px">대전광역시 대덕구청 복지과</small></td>
            <td class="td-amount">10,000,000원</td>
            <td>대덕구 지역 복지 소외계층 지원 및 복지시설 운영 활성화</td>
            <td class="td-center">지역사회 후원금</td>
          </tr>
        </tbody>
        <tfoot>
          <tr class="donation-total">
            <td><strong>합계</strong></td>
            <td class="td-amount">60,000,000원</td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="fol-notice" style="margin-top:24px">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      위 기부 내역은 당사가 공식 확인한 내용을 기준으로 작성되었습니다.
      세부 내역 및 영수증은 관련 기관을 통해 확인하실 수 있습니다.
    </div>

  </div><!-- /sub-content -->
</div><!-- /sub-wrap -->

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
