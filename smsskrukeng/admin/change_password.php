<?php

require_once __DIR__ . '/../includes/bootstrap.php';

$user = requireAdmin();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $currentPassword = (string) ($_POST['current_password'] ?? '');
    $newPassword = (string) ($_POST['new_password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    $hash = (string) $user['password_hash'];
    $validCurrent = password_verify($currentPassword, $hash);
    if (!$validCurrent && strlen($hash) === 64) {
        $validCurrent = hash_equals($hash, hash('sha256', $currentPassword));
    }

    if (!$validCurrent) {
        $errors[] = 'ข้อมูลปัจจุบันไม่ถูกต้อง';
    }
    if (strlen($newPassword) < 8) {
        $errors[] = 'ข้อมูลใหม่ต้องมีอย่างน้อย 8 ตัวอักษร';
    }
    if ($newPassword !== $confirmPassword) {
        $errors[] = 'ยืนยันข้อมูลใหม่ไม่ตรงกัน';
    }

    if (!$errors) {
        db()->prepare(
            'UPDATE users
             SET password_hash = :password_hash, must_change_password = 0
             WHERE user_id = :user_id'
        )->execute([
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'user_id' => $user['user_id'],
        ]);
        writeAuditLog((int) $user['user_id'], 'system', 'update', 'users', (int) $user['user_id'], 'อัปเดตข้อมูลบัญชี');
        $success = 'อัปเดตข้อมูลบัญชีสำเร็จ สามารถใช้งานหลังบ้านต่อได้แล้ว';
        $user['must_change_password'] = 0;
    }
}

renderHeader('Account Update');
?>
<h1>อัปเดตข้อมูลบัญชี Admin</h1>

<?php if ((int) $user['must_change_password'] === 1): ?>
    <section class="panel warning">
        <strong>จำเป็นต้องอัปเดตข้อมูลบัญชี:</strong> กรุณายืนยันข้อมูลความปลอดภัยก่อนใช้งานหลังบ้าน
    </section>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= h($error) ?></p>
<?php endforeach; ?>
<?php if ($success): ?>
    <p class="success"><?= h($success) ?></p>
    <p><a class="button" href="<?= h(url('/admin/index.php')) ?>">ไปหน้า Dashboard</a></p>
<?php endif; ?>

<section class="panel">
    <form method="post">
        <?= csrfField() ?>
        <label for="current_password">ข้อมูลปัจจุบัน</label>
        <input id="current_password" name="current_password" type="password" required>

        <label for="new_password">ข้อมูลใหม่</label>
        <input id="new_password" name="new_password" type="password" minlength="8" required>

        <label for="confirm_password">ยืนยันข้อมูลใหม่</label>
        <input id="confirm_password" name="confirm_password" type="password" minlength="8" required>

        <button type="submit">บันทึกข้อมูลใหม่</button>
    </form>
</section>
<?php renderFooter(); ?>
