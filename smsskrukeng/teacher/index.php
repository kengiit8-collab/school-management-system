<?php

require_once __DIR__ . '/../includes/bootstrap.php';

$user = requireTeacher();

$modules = db()->query(
    "SELECT
        m.module_code,
        m.module_name,
        m.description,
        COUNT(a.action_id) AS action_count,
        GROUP_CONCAT(a.action_name ORDER BY a.sort_order SEPARATOR ', ') AS action_names
     FROM roles r
     JOIN permissions p ON p.role_id = r.role_id AND p.is_allowed = 1
     JOIN modules m ON m.module_id = p.module_id AND m.is_active = 1
     JOIN actions a ON a.action_id = p.action_id AND a.is_active = 1
     WHERE r.role_code = 'teacher'
     GROUP BY m.module_id, m.module_code, m.module_name, m.description, m.sort_order
     ORDER BY m.sort_order"
)->fetchAll();

$recentLogs = [];
if (($user['role_code'] ?? '') === 'teacher') {
    $stmt = db()->prepare(
        'SELECT created_at, module_code, action_code, detail
         FROM audit_logs
         WHERE user_id = :user_id
         ORDER BY audit_log_id DESC
         LIMIT 5'
    );
    $stmt->execute(['user_id' => $user['user_id']]);
    $recentLogs = $stmt->fetchAll();
}

renderHeader('Teacher Dashboard');
?>
<div class="page-title-row">
    <div>
        <p class="eyebrow">Teacher Workspace</p>
        <h1>เมนูครู</h1>
        <p class="muted">พื้นที่ทำงานสำหรับครูและบุคลากร แสดงเฉพาะโมดูลและ action ที่ได้รับสิทธิ์ตามเอกสารออกแบบระบบ SMSS</p>
    </div>
    <span class="badge">เข้าสู่ระบบเป็น <?= h($user['display_name'] ?? $user['username'] ?? '-') ?></span>
</div>

<section class="grid">
    <div class="stat">
        <span>โมดูลที่เปิดให้ครู</span>
        <strong><?= h((string) count($modules)) ?></strong>
    </div>
    <div class="stat">
        <span>แหล่งสิทธิ์</span>
        <strong>DB</strong>
    </div>
    <div class="stat">
        <span>บทบาท</span>
        <strong><?= h($user['role_name'] ?? '-') ?></strong>
    </div>
</section>

<section class="panel teacher-intro">
    <h2>งานตามภาระครู</h2>
    <p>เลือกเมนูเพื่อดูรายละเอียดและขอบเขต action ที่ระบบอนุญาตให้ทำได้จริง ทุกการเปิดเมนูจะบันทึก audit log เพื่อให้ตรวจสอบย้อนหลังได้</p>
</section>

<?php if ($modules): ?>
    <section class="module-list teacher-module-list">
        <?php foreach ($modules as $module): ?>
            <a class="module-item teacher-module-card" href="<?= h(url('/teacher/module.php?module=' . rawurlencode($module['module_code']))) ?>">
                <div class="module-code"><?= h($module['module_code']) ?></div>
                <h3><?= h($module['module_name']) ?></h3>
                <p><?= h($module['description']) ?></p>
                <span class="badge"><?= h((string) $module['action_count']) ?> actions</span>
                <p class="muted"><?= h($module['action_names'] ?? '-') ?></p>
            </a>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <section class="panel warning">
        ยังไม่มีการกำหนดสิทธิ์สำหรับบทบาทครู กรุณาให้ผู้ดูแลระบบตรวจสอบ role และ permissions
    </section>
<?php endif; ?>

<?php if (($user['role_code'] ?? '') === 'teacher'): ?>
    <section class="panel">
        <h2>ประวัติการใช้งานล่าสุดของฉัน</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>เวลา</th>
                        <th>โมดูล</th>
                        <th>Action</th>
                        <th>รายละเอียด</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentLogs as $log): ?>
                        <tr>
                            <td><?= h($log['created_at']) ?></td>
                            <td><?= h($log['module_code']) ?></td>
                            <td><?= h($log['action_code']) ?></td>
                            <td><?= h($log['detail'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$recentLogs): ?>
                        <tr><td colspan="4" class="muted">ยังไม่มีประวัติการใช้งาน</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
<?php renderFooter(); ?>
