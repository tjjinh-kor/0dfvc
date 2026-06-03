  </div><!-- /adm-content -->
</div><!-- /adm-main -->
</div><!-- /adm-wrap -->
<script>
// 삭제 버튼 confirm
document.querySelectorAll('[data-confirm]').forEach(function(el) {
  el.addEventListener('click', function(e) {
    if (!confirm(this.dataset.confirm || '삭제하시겠습니까?')) e.preventDefault();
  });
});
// 폼 삭제 버튼
document.querySelectorAll('.del-form').forEach(function(f) {
  f.addEventListener('submit', function(e) {
    if (!confirm('삭제하시겠습니까? 복구할 수 없습니다.')) e.preventDefault();
  });
});
</script>
</body>
</html>
