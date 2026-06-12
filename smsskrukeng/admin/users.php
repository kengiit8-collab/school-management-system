<?php

require_once __DIR__ . '/../includes/bootstrap.php';

$currentUser = requireAdmin();
requirePermission('system', 'manage_users');

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $mode = $_POST['mode'] ?? '';

    if ($mode === 'create_user') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $displayName = trim((string) ($_POST['display_name'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $roleCode = trim((string) ($_POST['role_code'] ?? ''));
        $studentIdInput = trim((string) ($_POST['student_id'] ?? ''));
        $studentId = $studentIdInput === '' ? null : (int) $studentIdInput;

        if ($username === '' || !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
            $errors[] = 'ชื่อผู้ใช้ต้องเป็นภาษาอังกฤษ/ตัวเลข/._- ความยาว 3-50 ตัวอักษร';
        }
        if ($displayName === '') {
            $errors[] = 'กรุณากรอกชื่อที่แสดงในระบบ';
        }
        if (strlen($password) < 8) {
            $errors[] = 'ข้อมูลยืนยันตัวตนต้องมีอย่างน้อย 8 ตัวอักษร';
        }
        if (!in_array($roleCode, ['admin', 'officer', 'teacher', 'student'], true)) {
            $errors[] = 'กรุณาเลือกบทบาทผู้ใช้ให้ถูกต้อง';
        }
        if ($roleCode === 'student' && ($studentId === null || $studentId < 1)) {
            $errors[] = 'บัญชีนักเรียนต้องระบุ Student ID เป็นตัวเลขมากกว่า 0';
        }
        if ($roleCode !== 'student') {
            $studentId = null;
        }

        if (!$errors) {
            $roleStmt = db()->prepare('SELECT role_id, role_name FROM roles WHERE role_code = :role_code AND is_active = 1 LIMIT 1');
            $roleStmt->execute(['role_code' => $roleCode]);
            $role = $roleStmt->fetch();

            if (!$role) {
                $errors[] = 'ไม่พบบทบาทที่เลือกในฐานข้อมูล';
            }
        }

        if (!$errors) {
            try {
                $stmt = db()->prepare(
                    'INSERT INTO users (username, password_hash, display_name, role_id, student_id, must_change_password, is_active)
                     VALUES (:username, :password_hash, :display_name, :role_id, :student_id, 1, 1)'
                );
                $stmt->execute([
                    'username' => $username,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'display_name' => $displayName,
                    'role_id' => (int) $role['role_id'],
                    'student_id' => $studentId,
                ]);
                writeAuditLog((int) $currentUser['user_id'], 'system', 'manage_users', 'users', (int) db()->lastInsertId(), 'เพิ่มผู้ใช้บทบาท ' . $roleCode);
                $success = 'เพิ่มผู้ใช้บทบาท ' . ($role['role_name'] ?? $roleCode) . ' สำเร็จ';
            } catch (Throwable $e) {
                $errors[] = 'ไม่สามารถเพิ่มผู้ใช้ได้ อาจมี username ซ้ำ';
            }
        }
    }

    if ($mode === 'toggle_user') {
        $targetUserId = (int) ($_POST['user_id'] ?? 0);
        $nextStatus = (int) ($_POST['next_status'] ?? 0);

        if ($targetUserId === (int) $currentUser['user_id'] && $nextStatus === 0) {
            $errors[] = 'ไม่สามารถปิดใช้งานบัญชีของตนเอง';
        } else {
            db()->prepare('UPDATE users SET is_active = :is_active WHERE user_id = :user_id')
                ->execute(['is_active' => $nextStatus, 'user_id' => $targetUserId]);
            writeAuditLog((int) $currentUser['user_id'], 'system', 'manage_users', 'users', $targetUserId, $nextStatus ? 'เปิดใช้งานผู้ใช้' : 'ปิดใช้งานผู้ใช้');
            $success = 'อัปเดตสถานะผู้ใช้แล้ว';
        }
    }
}

$roles = db()->query(
    "SELECT role_code, role_name
     FROM roles
     WHERE role_code IN ('admin', 'officer', 'teacher', 'student') AND is_active = 1
     ORDER BY FIELD(role_code, 'admin', 'officer', 'teacher', 'student')"
)->fetchAll();

$users = db()->query(
    'SELECT u.user_id, u.username, u.display_name, u.student_id, u.is_active, u.last_login_at, r.role_code, r.role_name
     FROM users u
     JOIN roles r ON r.role_id = u.role_id
     ORDER BY u.user_id'
)->fetchAll();

renderHeader('Users');
?>
<h1>จัดการผู้ใช้</h1>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= h($error) ?></p>
<?php endforeach; ?>
<?php if ($success): ?>
    <p class="success"><?= h($success) ?></p>
<?php endif; ?>

<section class="panel">
    <h2>เพิ่มผู้ใช้</h2>
    <p class="muted">เพิ่มบัญชีผู้ใช้ได้ครบทั้ง Admin, Officer, Teacher และ Student โดยบัญชีนักเรียนต้องระบุ Student ID เพื่อผูกกับข้อมูลนักเรียน</p>
    <form method="post">
        <?= csrfField() ?>
        <input type="hidden" name="mode" value="create_user">
        <div class="form-grid">
            <div>
                <label for="username">Username</label>
                <input id="username" name="username" required>
            </div>
            <div>
                <label for="display_name">ชื่อที่แสดงในระบบ</label>
                <input id="display_name" name="display_name" required>
            </div>
            <div>
                <label for="password">ข้อมูลยืนยันตัวตนเริ่มต้น</label>
                <input id="password" name="password" type="password" minlength="8" required>
            </div>
            <div>
                <label for="role_code">บทบาท</label>
                <select id="role_code" name="role_code" required>
                    <option value="">-- เลือกบทบาท --</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= h($role['role_code']) ?>"><?= h($role['role_name']) ?> (<?= h($role['role_code']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="student_id">Student ID</label>
                <input id="student_id" name="student_id" type="number" min="1" placeholder="กรอกเมื่อเลือกบทบาทนักเรียน">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit">เพิ่มผู้ใช้</button>
        </div>
    </form>
</section>

<section class="panel">
    <h2>รายการผู้ใช้</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Display Name</th>
                <th>Role</th>
                <th>Student ID</th>
                <th>Status</th>
                <th>Last Login</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $item): ?>
                <?php $isActive = (int) $item['is_active'] === 1; ?>
                <tr>
                    <td><?= h((string) $item['user_id']) ?></td>
                    <td><?= h($item['username']) ?></td>
                    <td><?= h($item['display_name']) ?></td>
                    <td><?= h($item['role_name']) ?> <span class="muted">(<?= h($item['role_code']) ?>)</span></td>
                    <td><?= h($item['student_id'] ?? '-') ?></td>
                    <td><?= $isActive ? '<span class="badge">active</span>' : '<span class="error">inactive</span>' ?></td>
                    <td><?= h($item['last_login_at'] ?? '-') ?></td>
                    <td>
                        <form class="inline-form" method="post">
                            <?= csrfField() ?>
                            <input type="hidden" name="mode" value="toggle_user">
                            <input type="hidden" name="user_id" value="<?= h((string) $item['user_id']) ?>">
                            <input type="hidden" name="next_status" value="<?= $isActive ? '0' : '1' ?>">
                            <button class="<?= $isActive ? 'danger-button' : '' ?>" type="submit">
                                <?= $isActive ? 'ปิดใช้งาน' : 'เปิดใช้งาน' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php renderFooter(); ?>
