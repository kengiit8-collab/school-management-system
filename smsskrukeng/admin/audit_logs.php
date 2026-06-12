<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireAdmin();
requirePermission('system', 'audit');

$logs = db()->query(
    'SELECT l.audit_log_id, l.created_at, l.module_code, l.action_code,
            l.detail, l.ip_address, u.username
     FROM audit_logs l
     LEFT JOIN users u ON u.user_id = l.user_id
     ORDER BY l.audit_log_id DESC
     LIMIT 100'
)->fetchAll();

renderHeader('Audit Logs');
?>
<h1>Audit Logs</h1>

<section class="panel">
    <p>ประวัติการทำงานสำคัญของผู้ใช้ ใช้ตรวจสอบการเข้าออกระบบและการจัดการข้อมูลสำคัญ</p>
</section>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>เวลา</th>
            <th>ผู้ใช้</th>
            <th>โมดูล</th>
            <th>Action</th>
            <th>รายละเอียด</th>
            <th>IP</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= h((string) $log['audit_log_id']) ?></td>
                <td><?= h($log['created_at']) ?></td>
                <td><?= h($log['username'] ?? '-') ?></td>
                <td><?= h($log['module_code']) ?></td>
                <td><?= h($log['action_code']) ?></td>
                <td><?= h($log['detail'] ?? '-') ?></td>
                <td><?= h($log['ip_address'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$logs): ?>
            <tr><td colspan="7" class="muted">ยังไม่มี audit log</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
<?php renderFooter(); ?>
