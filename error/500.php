<?php
http_response_code(500);
require_once __DIR__ . '/../common/functions.php';
$menu = getCurrentMenu('', '');
require_once __DIR__ . '/../common/header.php';
?>
<main class="error-page inner">
    <div class="error-box">
        <p class="error-code">500</p>
        <h1 class="error-title">서버 오류가 발생했습니다</h1>
        <p class="error-desc">일시적인 오류입니다. 잠시 후 다시 시도해 주세요.</p>
        <a href="<?= BASE_PATH ?>/" class="btn-primary">홈으로 돌아가기</a>
    </div>
</main>
<?php require_once __DIR__ . '/../common/footer.php'; ?>
