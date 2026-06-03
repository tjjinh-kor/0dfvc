<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'inquiry');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/sub-pages.css">
<style>
.inquiry-form { max-width: 640px; }
.form-row {
  margin-bottom: 18px;
}
.form-row label {
  display: block;
  font-size: 13.5px;
  font-weight: 700;
  margin-bottom: 6px;
  color: var(--clr-text);
}
.form-row label .req {
  color: #e53935;
  margin-left: 3px;
}
.form-row input,
.form-row select,
.form-row textarea {
  width: 100%;
  padding: 10px 14px;
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  font-size: 14px;
  font-family: inherit;
  color: var(--clr-text);
  transition: border-color var(--ease);
  box-sizing: border-box;
}
.form-row input:focus,
.form-row select:focus,
.form-row textarea:focus { outline: none; border-color: var(--clr-primary); }
.form-row input.is-error,
.form-row textarea.is-error { border-color: #e53935; }
.form-row textarea { resize: vertical; min-height: 140px; }
.form-row .field-hint { font-size: 12px; color: var(--clr-text-sub); margin-top: 5px; }
.form-row .field-err  { font-size: 12px; color: #e53935; margin-top: 5px; display: none; }
.form-row .field-err.show { display: block; }
.form-agree {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 14px 16px;
  background: var(--clr-bg);
  border: 1px solid var(--clr-border);
  border-radius: var(--radius);
  margin-bottom: 24px;
  font-size: 13px;
  color: var(--clr-text-sub);
  line-height: 1.6;
}
.form-agree input[type="checkbox"] { margin-top: 2px; flex-shrink: 0; cursor: pointer; }
.form-submit { display: flex; gap: 12px; }
/* 완료 메시지 */
.inquiry-done {
  display: none;
  text-align: center;
  padding: 60px 20px;
}
.inquiry-done .done-icon { margin-bottom: 20px; }
.inquiry-done h3 { font-size: 20px; font-weight: 700; margin-bottom: 10px; color: var(--clr-primary); }
.inquiry-done p  { font-size: 14.5px; color: var(--clr-text-sub); line-height: 1.7; margin-bottom: 28px; }
</style>

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">문의하기</h2>

    <!-- 완료 메시지 -->
    <div class="inquiry-done" id="inquiry-done">
      <div class="done-icon">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#1a5c2a" stroke-width="1.5">
          <circle cx="12" cy="12" r="10"/>
          <path d="m9 12 2 2 4-4"/>
        </svg>
      </div>
      <h3>문의가 접수되었습니다.</h3>
      <p>담당자 확인 후 빠른 시일 내에 연락드리겠습니다.<br>이메일 또는 연락처로 답변을 보내드립니다.</p>
      <a href="/support/notice.php" class="btn btn-outline">공지사항으로</a>
    </div>

    <!-- 문의 폼 -->
    <div id="inquiry-form-wrap">
      <p style="font-size:14px; color:var(--clr-text-sub); margin-bottom:28px; line-height:1.7">
        궁금하신 사항을 남겨 주시면 담당자가 확인 후 연락드립니다.<br>
        <strong style="color:var(--clr-text)">대표전화</strong>로도 문의하실 수 있습니다: <strong style="color:var(--clr-primary)">042-610-3400</strong>
      </p>

      <form class="inquiry-form" id="inquiry-form" novalidate>

        <div class="form-row">
          <label for="f-name">이름<span class="req">*</span></label>
          <input type="text" id="f-name" placeholder="홍길동" maxlength="50" autocomplete="name">
          <div class="field-err" id="err-name">이름을 입력해 주세요.</div>
        </div>

        <div class="form-row">
          <label for="f-phone">연락처<span class="req">*</span></label>
          <input type="tel" id="f-phone" placeholder="010-0000-0000" maxlength="20" autocomplete="tel">
          <div class="field-err" id="err-phone">올바른 연락처를 입력해 주세요. (예: 010-1234-5678)</div>
        </div>

        <div class="form-row">
          <label for="f-email">이메일<span class="req">*</span></label>
          <input type="email" id="f-email" placeholder="example@email.com" maxlength="100" autocomplete="email">
          <div class="field-err" id="err-email">올바른 이메일 주소를 입력해 주세요.</div>
        </div>

        <div class="form-row">
          <label for="f-subject">제목<span class="req">*</span></label>
          <input type="text" id="f-subject" placeholder="문의 제목을 입력해 주세요." maxlength="200">
          <div class="field-err" id="err-subject">제목을 입력해 주세요.</div>
        </div>

        <div class="form-row">
          <label for="f-message">문의 내용<span class="req">*</span></label>
          <textarea id="f-message" placeholder="문의하실 내용을 자세히 입력해 주세요." maxlength="3000"></textarea>
          <div class="field-hint">최대 3,000자 / <span id="msg-count">0</span>자 입력됨</div>
          <div class="field-err" id="err-message">문의 내용을 입력해 주세요. (최소 10자)</div>
        </div>

        <div class="form-agree">
          <input type="checkbox" id="f-agree">
          <label for="f-agree" style="font-weight:normal; cursor:pointer">
            개인정보 수집·이용에 동의합니다.<br>
            <span style="font-size:12px">(수집항목: 이름·연락처·이메일, 이용목적: 문의 답변, 보유기간: 3년)</span>
          </label>
        </div>

        <div id="err-agree" class="field-err show" style="display:none; margin-bottom:16px">개인정보 수집·이용에 동의해 주세요.</div>

        <div class="form-submit">
          <button type="submit" class="btn btn-primary" id="submit-btn">문의 접수</button>
          <button type="button" class="btn btn-outline" onclick="resetForm()">초기화</button>
        </div>

      </form>
    </div>

  </div>
</div>

<script>
(function () {
  var API_BASE = '<?= API_URL ?>';

  var form    = document.getElementById('inquiry-form');
  var msgArea = document.getElementById('f-message');

  msgArea.addEventListener('input', function () {
    document.getElementById('msg-count').textContent = msgArea.value.length.toLocaleString();
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate()) return;
    submitForm();
  });

  function validate() {
    var ok = true;

    function check(id, errId, test) {
      var el  = document.getElementById(id);
      var err = document.getElementById(errId);
      if (!test(el.value.trim())) {
        el.classList.add('is-error');
        err.classList.add('show');
        if (ok) { el.focus(); ok = false; }
      } else {
        el.classList.remove('is-error');
        err.classList.remove('show');
      }
    }

    check('f-name',    'err-name',    function (v) { return v.length > 0; });
    check('f-phone',   'err-phone',   function (v) { return /^[\d\-+\s()]{7,20}$/.test(v); });
    check('f-email',   'err-email',   function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); });
    check('f-subject', 'err-subject', function (v) { return v.length > 0; });
    check('f-message', 'err-message', function (v) { return v.length >= 10; });

    var agreeEl  = document.getElementById('f-agree');
    var agreeErr = document.getElementById('err-agree');
    if (!agreeEl.checked) {
      agreeErr.style.display = 'block';
      if (ok) { agreeEl.focus(); ok = false; }
    } else {
      agreeErr.style.display = 'none';
    }

    return ok;
  }

  function submitForm() {
    var btn = document.getElementById('submit-btn');
    btn.disabled    = true;
    btn.textContent = '접수 중...';

    var payload = {
      name:    document.getElementById('f-name').value.trim(),
      phone:   document.getElementById('f-phone').value.trim(),
      email:   document.getElementById('f-email').value.trim(),
      subject: document.getElementById('f-subject').value.trim(),
      message: document.getElementById('f-message').value.trim(),
    };

    fetch(API_BASE + '/api/v1/support/inquiry', {
      method:  'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify(payload),
    })
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(showDone)
      .catch(function () {
        /* API 미연결 시 더미 성공 처리 */
        showDone();
      });
  }

  function showDone() {
    document.getElementById('inquiry-form-wrap').style.display = 'none';
    document.getElementById('inquiry-done').style.display      = 'block';
  }

  window.resetForm = function () {
    form.reset();
    document.getElementById('msg-count').textContent = '0';
    form.querySelectorAll('.is-error').forEach(function (el) { el.classList.remove('is-error'); });
    form.querySelectorAll('.field-err').forEach(function (el) { el.classList.remove('show'); el.style.display = ''; });
    document.getElementById('err-agree').style.display = 'none';
    document.getElementById('submit-btn').disabled = false;
    document.getElementById('submit-btn').textContent = '문의 접수';
  };

  /* 실시간 오류 해제 */
  ['f-name','f-phone','f-email','f-subject','f-message'].forEach(function (id) {
    document.getElementById(id).addEventListener('input', function () {
      this.classList.remove('is-error');
      var errEl = document.getElementById('err-' + id.replace('f-',''));
      if (errEl) errEl.classList.remove('show');
    });
  });
  document.getElementById('f-agree').addEventListener('change', function () {
    if (this.checked) document.getElementById('err-agree').style.display = 'none';
  });
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
