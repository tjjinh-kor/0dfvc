<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('market', 'wholesaler');
require_once dirname(__DIR__) . '/common/header.php';

$res  = apiGet('/api/wholesalers');
$data = $res['data'] ?? ['fruit' => [], 'veg' => []];
?>
<link rel="stylesheet" href="/assets/css/market.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">중도매인소개</h2>

    <div class="tab-wrap whs-tab-wrap">
      <ul class="tab-nav" role="tablist">
        <li><button class="tab-btn is-active" data-tab="fruit">과일</button></li>
        <li><button class="tab-btn" data-tab="veg">채소</button></li>
      </ul>

      <?php foreach (['fruit' => '과일', 'veg' => '채소'] as $key => $label):
        $members = $data[$key] ?? [];
      ?>
      <div class="tab-panel <?= $key === 'fruit' ? 'is-active' : '' ?>" data-tab="<?= $key ?>">
        <p class="panel-count" id="count-<?= $key ?>">
          <strong><?= $label ?></strong> 부류 중도매인 총 <strong><?= count($members) ?></strong>개소
        </p>

        <div class="tbl-wrap">
          <table class="tbl-wholesaler">
            <thead>
              <tr>
                <th style="width:72px">번호</th>
                <th style="width:150px">상호명</th>
                <th style="width:80px">대표자</th>
                <th>취급품목</th>
                <th style="width:128px">연락처</th>
                <th style="width:148px">비고</th>
              </tr>
            </thead>
            <tbody id="tbody-<?= $key ?>"></tbody>
          </table>
        </div>
        <div class="whs-pagination" id="pagination-<?= $key ?>"></div>
      </div>
      <?php endforeach; ?>

    </div><!-- /.tab-wrap -->
  </div>
</div>

<script>
var whsData  = <?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
var PAGE_SIZE = 15;
var pages    = { fruit: 1, veg: 1 };

function esc(v) {
  return String(v == null ? '' : v)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;')
    .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function renderTab(key) {
  var members = whsData[key] || [];
  var cur     = pages[key];
  var start   = (cur - 1) * PAGE_SIZE;
  var slice   = members.slice(start, start + PAGE_SIZE);
  var html    = '';

  if (!slice.length) {
    html = '<tr><td colspan="6" class="cent" style="padding:28px;color:var(--clr-text-sub);">'
         + '등록된 중도매인이 없습니다.</td></tr>';
  } else {
    slice.forEach(function (w) {
      var phone   = esc(w.phone);
      var website = esc(w.website_url);
      var note    = esc(w.note);

      var phoneCell = phone
        ? '<a href="tel:' + phone + '" class="tel-link">' + phone + '</a>'
        : '<span class="tbl-empty">-</span>';

      var noteCell = website
        ? '<a href="' + website + '" class="whs-site-link" target="_blank" rel="noopener noreferrer">홍보사이트</a>'
        : (note ? '<span class="tbl-note">' + note + '</span>' : '<span class="tbl-empty">-</span>');

      html += '<tr>'
        + '<td class="cent">' + esc(w.brokcode || '-') + '</td>'
        + '<td><strong>' + esc(w.company_name) + '</strong></td>'
        + '<td class="cent">' + esc(w.representative) + '</td>'
        + '<td>' + esc(w.items) + '</td>'
        + '<td class="cent">' + phoneCell + '</td>'
        + '<td class="cent">' + noteCell + '</td>'
        + '</tr>';
    });
  }

  document.getElementById('tbody-' + key).innerHTML = html;
  renderPagination(key);
}

function renderPagination(key) {
  var members = whsData[key] || [];
  var total   = Math.ceil(members.length / PAGE_SIZE);
  var cur     = pages[key];
  var el      = document.getElementById('pagination-' + key);
  if (total <= 1) { el.innerHTML = ''; return; }

  var range = pageRange(cur, total, 10);
  var html  = '';

  html += pgBtn('&laquo;', key, 1,       cur === 1);
  html += pgBtn('&lsaquo;', key, cur - 1, cur === 1);
  if (range[0] > 1) html += '<span class="pg-ellipsis">&hellip;</span>';
  range.forEach(function (p) {
    html += '<button class="pg-btn' + (p === cur ? ' is-active' : '')
          + '" onclick="gotoPage(\'' + key + '\',' + p + ')">' + p + '</button>';
  });
  if (range[range.length - 1] < total) html += '<span class="pg-ellipsis">&hellip;</span>';
  html += pgBtn('&rsaquo;', key, cur + 1, cur === total);
  html += pgBtn('&raquo;', key, total,   cur === total);

  el.innerHTML = html;
}

function pgBtn(label, key, page, disabled) {
  return '<button class="pg-btn" onclick="gotoPage(\'' + key + '\',' + page + ')"'
       + (disabled ? ' disabled' : '') + '>' + label + '</button>';
}

function pageRange(cur, total, max) {
  var half  = Math.floor(max / 2);
  var start = Math.max(1, cur - half);
  var end   = Math.min(total, start + max - 1);
  if (end - start + 1 < max) start = Math.max(1, end - max + 1);
  var out = [];
  for (var i = start; i <= end; i++) out.push(i);
  return out;
}

function gotoPage(key, p) {
  var members = whsData[key] || [];
  var total   = Math.ceil(members.length / PAGE_SIZE);
  if (p < 1 || p > total) return;
  pages[key] = p;
  renderTab(key);
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

document.addEventListener('DOMContentLoaded', function () {
  renderTab('fruit');
  renderTab('veg');

  /* 탭 전환 시 해당 탭을 1페이지로 초기화 */
  document.querySelectorAll('.whs-tab-wrap .tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var key = this.getAttribute('data-tab');
      pages[key] = 1;
      renderTab(key);
    });
  });
});
</script>

<script src="<?= BASE_PATH ?>/assets/js/tab.js"></script>
<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
