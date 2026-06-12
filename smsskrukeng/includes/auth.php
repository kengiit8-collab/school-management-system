<?php

declare(strict_types=1);

function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare(
        'SELECT u.*, r.role_code, r.role_name
         FROM users u
         JOIN roles r ON r.role_id = u.role_id
         WHERE u.user_id = :user_id AND u.is_active = 1
         LIMIT 1'
    );
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function login(string $username, string $password): bool
{
    $stmt = db()->prepare(
        'SELECT u.*, r.role_code
         FROM users u
         JOIN roles r ON r.role_id = u.role_id
         WHERE u.username = :username AND u.is_active = 1
         LIMIT 1'
    );
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if (!$user) {
        return false;
    }

    $hash = (string) $user['password_hash'];
    $valid = password_verify($password, $hash);

    // ตัว seed เริ่มต้นใช้ SHA-256 เพื่อให้ติดตั้งง่าย จากนั้นระบบจะเปลี่ยนเป็น password_hash() เมื่อเปลี่ยนรหัสผ่าน
    if (!$valid && strlen($hash) === 64) {
        $valid = hash_equals($hash, hash('sha256', $password));
    }

    if (!$valid) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['role_code'] = (string) $user['role_code'];

    db()->prepare('UPDATE users SET last_login_at = NOW() WHERE user_id = :user_id')
        ->execute(['user_id' => $user['user_id']]);

    writeAuditLog((int) $user['user_id'], 'system', 'login', 'users', (int) $user['user_id'], 'เข้าสู่ระบบ');

    return true;
}

function userHomePath(array $user): string
{
    return match ((string) ($user['role_code'] ?? '')) {
        'admin' => '/admin/index.php',
        'officer' => '/officer/index.php',
        'teacher' => '/teacher/index.php',
        'student' => '/student/index.php',
        default => '/login.php',
    };
}

function logout(): void
{
    $user = currentUser();
    if ($user) {
        writeAuditLog((int) $user['user_id'], 'system', 'logout', 'users', (int) $user['user_id'], 'ออกจากระบบ');
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function requireLogin(): array
{
    $user = currentUser();
    if (!$user) {
        redirect('/login.php');
    }

    return $user;
}

function requireAdmin(): array
{
    $user = requireLogin();
    if (($user['role_code'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Forbidden');
    }

    $currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
    if ((int) $user['must_change_password'] === 1 && $currentPage !== 'change_password.php') {
        redirect('/admin/change_password.php');
    }

    return $user;
}

function requireOfficer(): array
{
    $user = requireLogin();
    $roleCode = (string) ($user['role_code'] ?? '');
    if (!in_array($roleCode, ['admin', 'officer'], true)) {
        http_response_code(403);
        exit('Forbidden');
    }
    if ($roleCode === 'admin' && (int) $user['must_change_password'] === 1) {
        redirect('/admin/change_password.php');
    }

    return $user;
}

function requireTeacher(): array
{
    $user = requireLogin();
    $roleCode = (string) ($user['role_code'] ?? '');
    if (!in_array($roleCode, ['admin', 'teacher'], true)) {
        http_response_code(403);
        exit('Forbidden');
    }
    if ($roleCode === 'admin' && (int) $user['must_change_password'] === 1) {
        redirect('/admin/change_password.php');
    }

    return $user;
}

function requireStudent(): array
{
    $user = requireLogin();
    $roleCode = (string) ($user['role_code'] ?? '');
    if (!in_array($roleCode, ['admin', 'student'], true)) {
        http_response_code(403);
        exit('Forbidden');
    }
    if ($roleCode === 'admin' && (int) $user['must_change_password'] === 1) {
        redirect('/admin/change_password.php');
    }

    return $user;
}

function writeAuditLog(?int $userId, string $moduleCode, string $actionCode, ?string $referenceTable = null, ?int $referenceId = null, ?string $detail = null): void
{
    $stmt = db()->prepare(
        'INSERT INTO audit_logs (user_id, module_code, action_code, reference_table, reference_id, detail, ip_address)
         VALUES (:user_id, :module_code, :action_code, :reference_table, :reference_id, :detail, :ip_address)'
    );
    $stmt->execute([
        'user_id' => $userId,
        'module_code' => $moduleCode,
        'action_code' => $actionCode,
        'reference_table' => $referenceTable,
        'reference_id' => $referenceId,
        'detail' => $detail,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
}
