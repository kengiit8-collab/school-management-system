<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireAdmin();
requirePermission('system', 'configure');

$modules = db()->query(
    'SELECT m.module_code, m.module_name, m.description, m.sort_order,
            COUNT(p.permission_id) AS permission_count
     FROM modules m
     LEFT JOIN permissions p ON p.module_id = m.module_id AND p.is_allowed = 1
     WHERE m.is_active = 1
     GROUP BY m.module_id, m.module_code, m.module_name, m.description, m.sort_order
     ORDER BY m.sort_order'
)->fetchAll();

renderHeader('Modules');
?>
<h1>โมดูลระบบ</h1>

<section class="panel">
    <p>รายการนี้อ้างอิงจากคู่มือ SMSS และใช้เป็นฐานสำหรับเปิดเมนู/กำหนดสิทธิ์ในงานถัดไป</p>
</section>

<section class="module-list">
    <?php foreach ($modules as $module): ?>
        <article class="module-item">
            <div class="module-code"><?= h($module['module_code']) ?></div>
            <h3><?= h($module['module_name']) ?></h3>
            <p><?= h($module['description']) ?></p>
            <span class="badge"><?= h((string) $module['permission_count']) ?> permissions</span>
        </article>
    <?php endforeach; ?>
</section>
<?php renderFooter(); ?>

