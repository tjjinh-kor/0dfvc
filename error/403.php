<?php
http_response_code(403);
require_once __DIR__ . '/../common/functions.php';
$menu = getCurrentMenu('', '');
require_once __DIR__ . '/../common/header.php';
?>
<main class="error-page inner">
    <div class="error-box">
        <p class="error-code">403</p>
        <h1 class="error-title">접근이 거부되었습니다</h1>
        <p class="error-desc">요청하신 페이지에 접근할 권한이 없습니다.</p>
        <a href="<?= BASE_PATH ?>/" class="btn-primary">홈으로 돌아가기</a>
    </div>
</main>
<?php require_once __DIR__ . '/../common/footer.php'; ?>
