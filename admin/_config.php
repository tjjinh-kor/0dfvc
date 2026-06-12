<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── 환경 설정 로드 (DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_CHARSET 포함)
require_once __DIR__ . '/../config/env.php';

// ── 관리자 계정 ──────────────────────────────────────────────
// 배포 전: echo password_hash('원하는비밀번호', PASSWORD_BCRYPT); 로 해시 생성 후 아래 교체
define('ADMIN_LOGIN_ID',  'admin');
define('ADMIN_PASS_HASH', '');           // 비어 있으면 아래 개발용 평문 사용
define('ADMIN_PASS_DEV',  'admin1234'); // ADMIN_PASS_HASH 가 비어 있을 때만 유효

function admin_check_credentials(string $id, string $pass): bool {
    if ($id !== ADMIN_LOGIN_ID) return false;
    if (ADMIN_PASS_HASH !== '') {
        return password_verify($pass, ADMIN_PASS_HASH);
    }
    // 개발 환경 임시 — 프로덕션에서 반드시 ADMIN_PASS_HASH 설정
    return hash_equals(ADMIN_PASS_DEV, $pass);
}

// ── DB 연결 ──────────────────────────────────────────────────
function get_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// ── 인증 ─────────────────────────────────────────────────────
function admin_auth_required(): void {
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: ' . BASE_PATH . '/admin/login.php');
        exit;
    }
}

// ── CSRF ─────────────────────────────────────────────────────
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('보안 오류: CSRF 검증 실패. 뒤로 가서 다시 시도해주세요.');
    }
}

// ── Flash 메시지 ──────────────────────────────────────────────
function flash(string $type, string $msg): void {
    $_SESSION['admin_flash'] = compact('type', 'msg');
}

function get_flash(): ?array {
    if (!empty($_SESSION['admin_flash'])) {
        $f = $_SESSION['admin_flash'];
        unset($_SESSION['admin_flash']);
        return $f;
    }
    return null;
}

// ── Notice 첨부파일 업로드 경로 ───────────────────────────────
define('NOTICE_UPLOAD_DIR', APP_ROOT . '/uploads/notice');

// ── 사회공헌 활동사진 업로드 경로 ─────────────────────────────
define('SOCIAL_UPLOAD_DIR', APP_ROOT . '/uploads/social');

// ── Notice 파일 삭제 헬퍼 ─────────────────────────────────────
function delete_notice_file(PDO $db, int $fileId): void {
    $stmt = $db->prepare('SELECT stored_name FROM notice_files WHERE id = ?');
    $stmt->execute([$fileId]);
    $row = $stmt->fetch();
    if (!$row) return;
    $path = NOTICE_UPLOAD_DIR . '/' . $row['stored_name'];
    if (file_exists($path)) @unlink($path);
    $db->prepare('DELETE FROM notice_files WHERE id = ?')->execute([$fileId]);
}

// ── 사회공헌 활동사진 삭제 헬퍼 ──────────────────────────────
function delete_social_gallery_image(PDO $db, int $id): void {
    $stmt = $db->prepare('SELECT image_name FROM social_gallery WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['image_name']) {
        $path = SOCIAL_UPLOAD_DIR . '/' . $row['image_name'];
        if (file_exists($path)) @unlink($path);
    }
    $db->prepare('DELETE FROM social_gallery WHERE id = ?')->execute([$id]);
}

function delete_notice_files_cascade(PDO $db, int $noticeId): void {
    $stmt = $db->prepare('SELECT stored_name FROM notice_files WHERE notice_id = ?');
    $stmt->execute([$noticeId]);
    foreach ($stmt->fetchAll() as $row) {
        $path = NOTICE_UPLOAD_DIR . '/' . $row['stored_name'];
        if (file_exists($path)) @unlink($path);
    }
    $db->prepare('DELETE FROM notice_files WHERE notice_id = ?')->execute([$noticeId]);
}

// ── HTML 이스케이프 ───────────────────────────────────────────
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ── 페이지네이션 계산 ─────────────────────────────────────────
function pagination_data(int $total, int $page, int $perPage = 20): array {
    $lastPage = max(1, (int)ceil($total / $perPage));
    $page     = max(1, min($page, $lastPage));
    return [
        'total'     => $total,
        'page'      => $page,
        'per_page'  => $perPage,
        'last_page' => $lastPage,
        'offset'    => ($page - 1) * $perPage,
    ];
}
