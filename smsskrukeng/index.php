<?php

$config = require __DIR__ . '/config/config.php';
$appName = $config['app_name'] ?? 'SMSS ครูเก่ง';

$roles = [
    [
        'code' => 'Admin',
        'title' => 'ผู้ดูแลระบบ',
        'scope' => 'จัดการได้ทุกโมดูล',
        'description' => 'ดูแลผู้ใช้ สิทธิ์ โมดูล การตั้งค่าระบบ รายงาน และตรวจสอบประวัติการทำงานทั้งหมด',
        'features' => ['จัดการผู้ใช้', 'กำหนดสิทธิ์', 'ตั้งค่าระบบ', 'ตรวจสอบรายงาน'],
        'status' => 'เตรียมไว้แล้ว',
        'href' => 'login.php?role=admin',
        'label' => 'เข้าสู่ระบบ Admin',
    ],
    [
        'code' => 'Officer',
        'title' => 'เจ้าหน้าที่',
        'scope' => 'จัดการเฉพาะโมดูลที่ได้รับมอบหมาย',
        'description' => 'รับผิดชอบงานรายโมดูล เช่น การเงิน นักเรียน เอกสาร ข่าว หรือทะเบียนหนังสือราชการ',
        'features' => ['บันทึกข้อมูล', 'แก้ไขตามสิทธิ์', 'ตรวจสอบรายการ', 'ออกรายงานเฉพาะงาน'],
        'status' => 'เปิดใช้งาน',
        'href' => 'login.php?role=officer',
        'label' => 'เข้าสู่เมนูเจ้าหน้าที่',
    ],
    [
        'code' => 'Teacher',
        'title' => 'ครู',
        'scope' => 'บันทึก/ดูข้อมูลตามหน้าที่',
        'description' => 'ใช้ระบบตามภาระงาน เช่น การลา การไปราชการ การมาเรียน ตารางสอน ผลการเรียน และงานเอกสาร',
        'features' => ['บันทึกข้อมูลตามหน้าที่', 'ดูข้อมูลห้องเรียน', 'ส่งคำขอ', 'ดูรายงานที่เกี่ยวข้อง'],
        'status' => 'เปิดใช้งาน',
        'href' => 'login.php?role=teacher',
        'label' => 'เข้าสู่เมนูครู',
    ],
    [
        'code' => 'Student',
        'title' => 'นักเรียน',
        'scope' => 'ใช้งานเฉพาะระบบนักเรียน',
        'description' => 'เข้าใช้ข้อมูลส่วนตัว ระบบสอบออนไลน์ ผลสอบ ข้อมูลการมาเรียน สุขภาพ และบริการนักเรียนที่เปิดให้ใช้',
        'features' => ['เข้าสอบ', 'ดูผลสอบ', 'ดูข้อมูลของตนเอง', 'ติดตามสถานะที่เกี่ยวข้อง'],
        'status' => 'เปิดใช้งาน',
        'href' => 'login.php?role=student',
        'label' => 'เข้าสู่เมนูนักเรียน',
    ],
];

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($appName) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="home-page">
    <header class="home-header">
        <div>
            <p class="eyebrow">School Management Support System</p>
            <h1><?= h($appName) ?></h1>
            <p class="lead">หน้าหลักสำหรับเข้าใช้งานตามบทบาทของระบบ เปิดใช้งานแล้วสำหรับ Admin เจ้าหน้าที่ ครู และนักเรียน</p>
        </div>
    </header>

    <main class="home-shell">
        <section class="role-grid" aria-label="บทบาทผู้ใช้งานระบบ">
            <?php foreach ($roles as $role): ?>
                <article class="role-card role-<?= h(strtolower($role['code'])) ?>">
                    <div class="role-card-head">
                        <span class="role-code"><?= h($role['code']) ?></span>
                        <span class="role-status"><?= h($role['status']) ?></span>
                    </div>
                    <h2><?= h($role['title']) ?></h2>
                    <p class="role-scope"><?= h($role['scope']) ?></p>
                    <p><?= h($role['description']) ?></p>
                    <ul>
                        <?php foreach ($role['features'] as $feature): ?>
                            <li><?= h($feature) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="button role-link" href="<?= h($role['href']) ?>"><?= h($role['label']) ?></a>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="home-note">
            <h2>ขอบเขตงานรอบนี้</h2>
            <p>หน้าแรกนี้รองรับบทบาท Admin, Officer, Teacher และ Student ครบแล้ว ลิงก์แต่ละบทบาทจะพาเข้าสู่พื้นที่ทำงานของตนเอง และระบบจะตรวจสิทธิ์ซ้ำหลัง login ทุกครั้ง</p>
        </section>
    </main>
</body>
</html>
