<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireAdmin();
requirePermission('system', 'manage_permissions');

$summary = adminPermissionSummary();
$actions = db()->query('SELECT action_code, action_name FROM actions WHERE is_active = 1 ORDER BY sort_order')->fetchAll();

renderHeader('Admin Permissions');
?>
<h1>Admin Permissions</h1>

<section class="panel">
    <p>หน้านี้ตรวจว่า Admin ได้สิทธิ์ครบทุก action ในทุก module หรือไม่</p>
</section>

<table>
    <thead>
        <tr>
            <th>Module Code</th>
            <th>Module Name</th>
            <th>Allowed</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($summary as $row): ?>
            <?php $complete = (int) $row['allowed_actions'] === (int) $row['total_actions']; ?>
            <tr>
                <td><?= h($row['module_code']) ?></td>
                <td><?= h($row['module_name']) ?></td>
                <td><?= h($row['allowed_actions'] . '/' . $row['total_actions']) ?></td>
                <td><?= $complete ? '<span class="badge">ครบ</span>' : '<span class="error">ไม่ครบ</span>' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<section class="panel">
    <h2>Actions ที่ใช้ในระบบ</h2>
    <table>
        <thead>
            <tr>
                <th>Action Code</th>
                <th>Action Name</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($actions as $action): ?>
                <tr>
                    <td><?= h($action['action_code']) ?></td>
                    <td><?= h($action['action_name']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php renderFooter(); ?>

