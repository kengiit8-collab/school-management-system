<?php

require_once __DIR__ . '/includes/bootstrap.php';

$currentUser = currentUser();
if ($currentUser) {
    redirect(userHomePath($currentUser));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (login($username, $password)) {
        redirect(userHomePath(currentUser() ?? []));
    }

    $error = 'ข้อมูลเข้าสู่ระบบไม่ถูกต้อง';
}

$targetRole = $_GET['role'] ?? '';
$loginTitle = match ($targetRole) {
    'officer' => 'เข้าสู่ระบบเจ้าหน้าที่',
    'teacher' => 'เข้าสู่ระบบครู',
    'student' => 'เข้าสู่ระบบนักเรียน',
    default => 'เข้าสู่ระบบ',
};

renderHeader('Login');
?>
<section class="panel login-box">
    <h1><?= h($loginTitle) ?></h1>
    <?php if ($error): ?>
        <p class="error"><?= h($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label for="username">ชื่อผู้ใช้</label>
        <input id="username" name="username" autocomplete="username" required>

        <label for="password">ข้อมูลยืนยันตัวตน</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <button type="submit">เข้าสู่ระบบ</button>
    </form>
</section>
<?php renderFooter(); ?>
