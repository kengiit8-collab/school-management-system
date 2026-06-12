<?php

require_once __DIR__ . '/../includes/bootstrap.php';

$user = requireAdmin();

$counts = [
    'modules' => (int) db()->query('SELECT COUNT(*) FROM modules WHERE is_active = 1')->fetchColumn(),
    'actions' => (int) db()->query('SELECT COUNT(*) FROM actions WHERE is_active = 1')->fetchColumn(),
    'permissions' => (int) db()->query(
        "SELECT COUNT(*)
         FROM permissions p
         JOIN roles r ON r.role_id = p.role_id
         WHERE r.role_code = 'admin' AND p.is_allowed = 1"
    )->fetchColumn(),
    'users' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'audit_logs' => (int) db()->query('SELECT COUNT(*) FROM audit_logs')->fetchColumn(),
];

$recentLogs = db()->query(
    'SELECT l.created_at, l.module_code, l.action_code, l.detail, u.username
     FROM audit_logs l
     LEFT JOIN users u ON u.user_id = l.user_id
     ORDER BY l.audit_log_id DESC
     LIMIT 8'
)->fetchAll();

renderHeader('Admin Dashboard');
?>
<h1>Admin Dashboard</h1>

<section class="panel">
    <h2>ภาพรวมผู้ดูแลระบบ</h2>
    <p>Admin เป็นบทบาทหลักสำหรับจัดการทุกโมดูลของระบบ SMSS ครูเก่ง รอบนี้เปิดใช้งานแกนหลังบ้านก่อน ได้แก่ โมดูล สิทธิ์ ผู้ใช้ และประวัติการทำงาน</p>
    <div class="toolbar">
        <a class="button" href="<?= h(url('/admin/modules.php')) ?>">จัดการโมดูล</a>
        <a class="button" href="<?= h(url('/admin/permissions.php')) ?>">ตรวจสิทธิ์ Admin</a>
        <a class="button" href="<?= h(url('/admin/users.php')) ?>">จัดการผู้ใช้</a>
        <a class="button" href="<?= h(url('/admin/audit_logs.php')) ?>">ดู Audit Logs</a>
    </div>
</section>

<section class="grid">
    <div class="stat"><span>Modules</span><strong><?= h((string) $counts['modules']) ?></strong></div>
    <div class="stat"><span>Actions</span><strong><?= h((string) $counts['actions']) ?></strong></div>
    <div class="stat"><span>Admin Permissions</span><strong><?= h((string) $counts['permissions']) ?></strong></div>
    <div class="stat"><span>Users</span><strong><?= h((string) $counts['users']) ?></strong></div>
    <div class="stat"><span>Audit Logs</span><strong><?= h((string) $counts['audit_logs']) ?></strong></div>
</section>

<section class="panel">
    <h2>ประวัติการทำงานล่าสุด</h2>
    <table>
        <thead>
            <tr>
                <th>เวลา</th>
                <th>ผู้ใช้</th>
                <th>โมดูล</th>
                <th>Action</th>
                <th>รายละเอียด</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentLogs as $log): ?>
                <tr>
                    <td><?= h($log['created_at']) ?></td>
                    <td><?= h($log['username'] ?? '-') ?></td>
                    <td><?= h($log['module_code']) ?></td>
                    <td><?= h($log['action_code']) ?></td>
                    <td><?= h($log['detail'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$recentLogs): ?>
                <tr><td colspan="5" class="muted">ยังไม่มีประวัติการทำงาน</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
<?php renderFooter(); ?>

