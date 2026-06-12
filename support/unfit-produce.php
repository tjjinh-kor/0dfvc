<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'unfit-produce');
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/support.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">부적합농산물공시</h2>

    <p class="unfit-desc">
      현재 반입금지 기간 중인 부적합 농산물을 공시합니다.
      해당 품목은 반입금지 기간 동안 대전청과에 입하가 제한됩니다.
    </p>

    <div class="page-spinner" id="spinner" style="display:none">
      <div class="spinner-ring"></div>
      <span>목록을 불러오는 중...</span>
    </div>

    <div class="page-error" id="page-error" style="display:none">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">목록을 불러오는 데 실패했습니다.</p>
      <button class="btn btn-outline btn-sm" onclick="loadData()">다시 시도</button>
    </div>

    <div id="data-wrap" style="display:none">
      <div class="tbl-wrap">
        <table class="tbl-unfit">
          <thead>
            <tr>
              <th style="width:50px">순번</th>
              <th style="min-width:100px">품목명</th>
              <th style="width:110px">생산자</th>
              <th style="width:110px">산지명</th>
              <th style="min-width:160px">검출성분</th>
              <th style="width:200px">반입금지기간</th>
            </tr>
          </thead>
          <tbody id="data-tbody"></tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<script>
(function () {
  var API_BASE = '<?= API_URL ?>';

  window.loadData = function () {
    document.getElementById('spinner').style.display    = 'flex';
    document.getElementById('page-error').style.display = 'none';
    document.getElementById('data-wrap').style.display  = 'none';

    fetch(API_BASE + '/api/unfit')
      .then(function (r) {
        return r.json().then(function (body) { return { ok: r.ok, body: body }; });
      })
      .then(function (result) {
        if (result.ok && result.body.success) {
          render(result.body.data.items || []);
        } else {
          throw new Error('api_error');
        }
      })
      .catch(function () {
        document.getElementById('spinner').style.display    = 'none';
        document.getElementById('page-error').style.display = 'flex';
      });
  };

  function render(rows) {
    document.getElementById('spinner').style.display = 'none';
    var tbody = document.getElementById('data-tbody');

    if (!rows.length) {
      tbody.innerHTML = '<tr><td colspan="6" class="no-data">현재 반입금지 중인 농산물이 없습니다.</td></tr>';
      document.getElementById('data-wrap').style.display = 'block';
      return;
    }

    var html = '';
    rows.forEach(function (r, i) {
      var period = esc(r.ban_start_date || '') + ' ~ ' + esc(r.ban_end_date || '');
      html += '<tr>'
        + '<td class="cent">' + (i + 1) + '</td>'
        + '<td><strong>' + esc(r.item_name || '') + '</strong></td>'
        + '<td class="cent">' + esc(r.producer_name || '') + '</td>'
        + '<td class="cent">' + esc(r.origin_area || '') + '</td>'
        + '<td>' + esc(r.detected_component || '') + '</td>'
        + '<td class="cent ban-period">' + period + '</td>'
        + '</tr>';
    });
    tbody.innerHTML = html;
    document.getElementById('data-wrap').style.display = 'block';
  }

  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  }

  loadData();
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
