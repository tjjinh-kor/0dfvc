<?php
require_once dirname(__DIR__) . '/common/functions.php';
$menu = getCurrentMenu('support', 'notice');
$noticeId = max(0, (int)($_GET['id'] ?? 0));
require_once dirname(__DIR__) . '/common/header.php';
?>
<link rel="stylesheet" href="/assets/css/support.css">

<div class="sub-wrap">
  <?php require_once dirname(__DIR__) . '/common/nav.php'; ?>

  <div class="sub-content">
    <h2 class="sub-content-title">공지사항</h2>

    <div class="page-spinner" id="spinner">
      <div class="spinner-ring"></div>
      <span>공지사항을 불러오는 중...</span>
    </div>

    <div class="page-error" id="page-error" style="display:none">
      <svg class="err-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <p class="err-msg">공지사항을 불러오는 데 실패했습니다.</p>
      <a href="/support/notice.php" class="btn btn-outline btn-sm">목록으로</a>
    </div>

    <div id="view-wrap" style="display:none">
      <div class="notice-view-head">
        <div class="notice-view-title" id="nv-title"></div>
        <div class="notice-view-meta">
          <span>등록일: <strong id="nv-date"></strong></span>
          <span>조회수: <strong id="nv-views"></strong></span>
        </div>
      </div>

      <div class="notice-view-body" id="nv-body"></div>

      <!-- 첨부파일 -->
      <div id="nv-files"></div>

      <div class="notice-nav" id="notice-nav"></div>

      <div class="notice-back">
        <a href="/support/notice.php" class="btn btn-outline">목록으로</a>
      </div>
    </div>

  </div>
</div>

<script>
(function () {
  var API_BASE  = '<?= API_URL ?>';
  var NOTICE_ID = <?= $noticeId ?>;

  var EXT_LABEL = {
    pdf:'PDF', hwp:'HWP', hwpx:'HWP', doc:'DOC', docx:'DOC',
    xls:'XLS', xlsx:'XLS', jpg:'IMG', png:'IMG', zip:'ZIP'
  };
  var EXT_COLOR = {
    pdf:'ext-pdf', hwp:'ext-hwp', hwpx:'ext-hwp', doc:'ext-doc', docx:'ext-doc',
    xls:'ext-xls', xlsx:'ext-xls', jpg:'ext-img', png:'ext-img', zip:'ext-zip'
  };

  function init() {
    if (!NOTICE_ID) { showError(); return; }
    loadNotice();
  }

  function loadNotice() {
    fetch(API_BASE + '/api/notice/' + NOTICE_ID)
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (res) { renderNotice(res.data || res); })
      .catch(function () { showError(); });
  }

  function renderNotice(n) {
    document.getElementById('spinner').style.display = 'none';
    document.getElementById('nv-title').textContent = n.title || '';
    document.getElementById('nv-date').textContent  = (n.created_at || '').substring(0, 10);
    document.getElementById('nv-views').textContent = Number(n.view_count || 0).toLocaleString();
    document.getElementById('nv-body').textContent  = n.content || '';

    // 첨부파일
    var filesEl = document.getElementById('nv-files');
    if (n.files && n.files.length) {
      var html = '<div class="nv-files">'
        + '<div class="nv-files-title">첨부파일 <span class="nv-files-count">' + n.files.length + '</span></div>'
        + '<ul class="nv-files-list">';
      n.files.forEach(function (f) {
        var ext   = f.original_name.split('.').pop().toLowerCase();
        var label = EXT_LABEL[ext] || ext.toUpperCase();
        var color = EXT_COLOR[ext] || 'ext-etc';
        var size  = fmtSize(f.file_size);
        html += '<li class="nv-file-item">'
          + '<span class="nf-badge ' + color + '">' + esc(label) + '</span>'
          + '<a href="' + esc(f.download_url) + '" class="nv-file-link" download>'
          + '<span class="nv-file-name">' + esc(f.original_name) + '</span>'
          + '</a>'
          + '<span class="nv-file-size">' + size + '</span>'
          + '<a href="' + esc(f.download_url) + '" class="nv-file-dl" download>'
          + '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">'
          + '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>'
          + '<polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>'
          + '</a>'
          + '</li>';
      });
      html += '</ul></div>';
      filesEl.innerHTML = html;
    } else {
      filesEl.innerHTML = '';
    }

    // 이전/다음글
    var prevHtml = n.prev
      ? '<a href="/support/notice-view.php?id=' + n.prev.id + '">' + esc(n.prev.title) + '</a>'
      : '<span class="notice-nav-none">이전 글이 없습니다.</span>';
    var nextHtml = n.next
      ? '<a href="/support/notice-view.php?id=' + n.next.id + '">' + esc(n.next.title) + '</a>'
      : '<span class="notice-nav-none">다음 글이 없습니다.</span>';

    document.getElementById('notice-nav').innerHTML =
      '<div class="notice-nav-item"><span class="nav-label">다음 글</span>' + nextHtml + '</div>' +
      '<div class="notice-nav-item"><span class="nav-label">이전 글</span>' + prevHtml + '</div>';

    document.getElementById('view-wrap').style.display = 'block';
  }

  function showError() {
    document.getElementById('spinner').style.display = 'none';
    document.getElementById('page-error').style.display = 'flex';
  }

  function fmtSize(b) {
    if (b < 1024)    return b + 'B';
    if (b < 1048576) return (b / 1024).toFixed(1) + 'KB';
    return (b / 1048576).toFixed(1) + 'MB';
  }

  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  init();
}());
</script>

<?php require_once dirname(__DIR__) . '/common/footer.php'; ?>
