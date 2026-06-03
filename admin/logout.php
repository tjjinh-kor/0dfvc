<?php
require_once __DIR__ . '/_config.php';
$_SESSION = [];
session_destroy();
header('Location: ' . BASE_PATH . '/admin/login.php');
exit;
