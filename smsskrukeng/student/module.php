<?php

require_once __DIR__ . '/../includes/bootstrap.php';

$user = requireStudent();
$moduleCode = trim((string) ($_GET['module'] ?? ''));

if ($moduleCode === '') {
    redirect('/student/index.php');
}

$stmt = db()->prepare(
    "SELECT
        m.module_code,
        m.module_name,
        m.description,
        GROUP_CONCAT(a.action_code ORDER BY a.sort_order SEPARATOR ',') AS action_codes,
        GROUP_CONCAT(a.action_name ORDER BY a.sort_order SEPARATOR ', ') AS action_names
     FROM roles r
     JOIN permissions p ON p.role_id = r.role_id AND p.is_allowed = 1
     JOIN modules m ON m.module_id = p.module_id AND m.is_active = 1
     JOIN actions a ON a.action_id = p.action_id AND a.is_active = 1
     WHERE r.role_code = 'student'
       AND m.module_code = :module_code
     GROUP BY m.module_id, m.module_code, m.module_name, m.description
     LIMIT 1"
);
$stmt->execute(['module_code' => $moduleCode]);
$module = $stmt->fetch();

if (!$module) {
    http_response_code(403);
    exit('Permission denied');
}

writeAuditLog((int) $user['user_id'], $module['module_code'], 'view', 'modules', null, 'เปิดเมนูนักเรียน: ' . $module['module_name']);

$actionCodes = array_filter(explode(',', (string) ($module['action_codes'] ?? '')));
$actionNames = array_filter(array_map('trim', explode(',', (string) ($module['action_names'] ?? ''))));

renderHeader($module['module_name']);
?>
<p><a href="<?= h(url('/student/index.php')) ?>">&larr; กลับเมนูนักเรียน</a></p>

<section class="panel student-detail">
    <div class="module-code"><?= h($module['module_code']) ?></div>
    <h1><?= h($module['module_name']) ?></h1>
    <p><?= h($module['description']) ?></p>
</section>

<section class="panel">
    <h2>Action ที่ได้รับสิทธิ์</h2>
    <div class="action-list">
        <?php foreach ($actionNames as $index => $actionName): ?>
            <span class="badge"><?= h($actionName) ?><?= isset($actionCodes[$index]) ? ' (' . h($actionCodes[$index]) . ')' : '' ?></span>
        <?php endforeach; ?>
    </div>
</section>

<section class="panel student-flow">
    <h2>สถานะงาน</h2>
    <p>เมนูนี้ตรวจสิทธิ์นักเรียนจากฐานข้อมูลและบันทึก audit log แล้ว ใช้เป็นจุดเข้าดูข้อมูลหรือเริ่มใช้งานบริการของนักเรียนตาม module ที่ได้รับอนุญาต</p>
</section>
<?php renderFooter(); ?>
