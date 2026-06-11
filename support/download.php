<?php
require_once dirname(__DIR__) . '/config/env.php';

$fileId = max(0, (int)($_GET['id'] ?? 0));
if (!$fileId) {
    http_response_code(400);
    exit('잘못된 요청입니다.');
}

try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $stmt = $pdo->prepare(
        'SELECT original_name, stored_name, file_path, file_size FROM notice_files WHERE id = ?'
    );
    $stmt->execute([$fileId]);
    $file = $stmt->fetch();
} catch (Throwable $e) {
    http_response_code(500);
    exit('서버 오류가 발생했습니다.');
}

if (!$file) {
    http_response_code(404);
    exit('파일을 찾을 수 없습니다.');
}

$physicalPath = APP_ROOT . '/' . $file['file_path'];
if (!is_file($physicalPath)) {
    http_response_code(404);
    exit('파일이 존재하지 않습니다.');
}

// 확장자 → MIME
$ext = strtolower(pathinfo($file['stored_name'], PATHINFO_EXTENSION));
$mimeMap = [
    'pdf'  => 'application/pdf',
    'hwp'  => 'application/x-hwp',
    'hwpx' => 'application/x-hwpx',
    'doc'  => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls'  => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'jpg'  => 'image/jpeg',
    'png'  => 'image/png',
    'zip'  => 'application/zip',
];
$mime = $mimeMap[$ext] ?? 'application/octet-stream';

// 한글 파일명 RFC 5987 인코딩
$originalName  = $file['original_name'];
$encodedName   = rawurlencode($originalName);
$asciiName     = preg_replace('/[^\x20-\x7E]/', '_', $originalName); // ASCII fallback

while (ob_get_level()) ob_end_clean();

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $asciiName . '"; filename*=UTF-8\'\'' . $encodedName);
header('Content-Length: ' . filesize($physicalPath));
header('Cache-Control: private, no-cache, no-store');
header('Pragma: no-cache');

readfile($physicalPath);
exit;
