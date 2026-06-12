<?php

declare(strict_types=1);

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path): string
{
    global $config;
    return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? null;
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($sessionToken) || $sessionToken === '' || !is_string($token) || !hash_equals($sessionToken, $token)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }
}

function renderHeader(string $title): void
{
    global $config;
    $user = currentUser();
    echo '<!doctype html><html lang="th"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($title) . ' - ' . h($config['app_name']) . '</title>';
    echo '<link rel="stylesheet" href="' . h(url('/assets/style.css')) . '">';
    echo '</head><body><header class="topbar">';
    echo '<a class="brand" href="' . h(url($user ? userHomePath($user) : '/')) . '">' . h($config['app_name']) . '</a>';
    if ($user) {
        echo '<nav>';
        if (($user['role_code'] ?? '') === 'admin') {
            echo '<a href="' . h(url('/admin/index.php')) . '">Dashboard</a>';
            echo '<a href="' . h(url('/admin/modules.php')) . '">Modules</a>';
            echo '<a href="' . h(url('/admin/permissions.php')) . '">Permissions</a>';
            echo '<a href="' . h(url('/admin/users.php')) . '">Users</a>';
            echo '<a href="' . h(url('/admin/audit_logs.php')) . '">Audit Logs</a>';
            echo '<a href="' . h(url('/admin/change_password.php')) . '">Account</a>';
            echo '<a href="' . h(url('/officer/index.php')) . '">Officer View</a>';
            echo '<a href="' . h(url('/teacher/index.php')) . '">Teacher View</a>';
            echo '<a href="' . h(url('/student/index.php')) . '">Student View</a>';
        } elseif (($user['role_code'] ?? '') === 'officer') {
            echo '<a href="' . h(url('/officer/index.php')) . '">เมนูเจ้าหน้าที่</a>';
        } elseif (($user['role_code'] ?? '') === 'teacher') {
            echo '<a href="' . h(url('/teacher/index.php')) . '">เมนูครู</a>';
        } elseif (($user['role_code'] ?? '') === 'student') {
            echo '<a href="' . h(url('/student/index.php')) . '">เมนูนักเรียน</a>';
        }
        echo '<a href="' . h(url('/logout.php')) . '">Logout</a>';
        echo '</nav>';
    }
    echo '</header><main class="container">';
}

function renderFooter(): void
{
    echo '</main></body></html>';
}
