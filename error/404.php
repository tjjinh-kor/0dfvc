<?php
http_response_code(404);
require_once __DIR__ . '/../common/functions.php';
$menu = getCurrentMenu('', '');
require_once __DIR__ . '/../common/header.php';
?>
<main class="error-page inner">
    <div class="error-box">
        <p class="error-code">404</p>
        <h1 class="error-title">페이지를 찾을 수 없습니다</h1>
        <p class="error-desc">요청하신 페이지가 존재하지 않거나 이동되었습니다.</p>
        <a href="<?= BASE_PATH ?>/" class="btn-primary">홈으로 돌아가기</a>
    </div>
</main>
<?php require_once __DIR__ . '/../common/footer.php'; ?>
