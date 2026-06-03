<?php
require_once __DIR__ . '/_config.php';

// 이미 로그인 상태
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: ' . BASE_PATH . '/admin/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = trim($_POST['login_id'] ?? '');
    $pass = $_POST['login_pass'] ?? '';

    if ($id === '' || $pass === '') {
        $error = '아이디와 비밀번호를 입력해주세요.';
    } elseif (!admin_check_credentials($id, $pass)) {
        sleep(1); // 무차별 대입 공격 지연
        $error = '아이디 또는 비밀번호가 올바르지 않습니다.';
    } else {
        // 세션 고정 공격 방지
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id']        = $id;
        $_SESSION['admin_login_time']= time();
        // CSRF 토큰 발급
        csrf_token();
        header('Location: ' . BASE_PATH . '/admin/index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>관리자 로그인 - 대전청과</title>
  <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/admin.css">
</head>
<body>
<div class="login-page">
  <div class="login-box">
    <div class="login-logo">
      <div class="login-logo-title">대전청과(주)</div>
      <div class="login-logo-sub">관리자 시스템 로그인</div>
    </div>

    <?php if ($error): ?>
    <div class="login-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form class="login-form" method="POST" action="<?= BASE_PATH ?>/admin/login.php" autocomplete="off">
      <div class="form-row">
        <label for="login_id">아이디</label>
        <input type="text" id="login_id" name="login_id"
               value="<?= e($_POST['login_id'] ?? '') ?>"
               placeholder="관리자 아이디" maxlength="50" autocomplete="username" required>
      </div>
      <div class="form-row">
        <label for="login_pass">비밀번호</label>
        <input type="password" id="login_pass" name="login_pass"
               placeholder="비밀번호" maxlength="100" autocomplete="current-password" required>
      </div>
      <button type="submit" class="login-btn">로그인</button>
    </form>
  </div>
</div>
</body>
</html>
