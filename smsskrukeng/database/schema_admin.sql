-- SMSS Krukeng Admin database schema
-- Target: MySQL / MariaDB
-- Initial login for testing:
--   username: admin
--   password: admin1234
--
-- IMPORTANT: Change the admin password immediately after first login.

SET NAMES utf8mb4;
SET time_zone = '+07:00';

CREATE DATABASE IF NOT EXISTS smsskrukeng
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE smsskrukeng;

CREATE TABLE IF NOT EXISTS roles (
    role_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_code VARCHAR(50) NOT NULL UNIQUE,
    role_name VARCHAR(100) NOT NULL,
    description VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS modules (
    module_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_code VARCHAR(50) NOT NULL UNIQUE,
    module_name VARCHAR(150) NOT NULL,
    description VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS actions (
    action_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    action_code VARCHAR(50) NOT NULL UNIQUE,
    action_name VARCHAR(100) NOT NULL,
    description VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS permissions (
    permission_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id BIGINT UNSIGNED NOT NULL,
    module_id BIGINT UNSIGNED NOT NULL,
    action_id BIGINT UNSIGNED NOT NULL,
    is_allowed TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_permissions_role_module_action (role_id, module_id, action_id),
    CONSTRAINT fk_permissions_role
        FOREIGN KEY (role_id) REFERENCES roles(role_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_permissions_module
        FOREIGN KEY (module_id) REFERENCES modules(module_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_permissions_action
        FOREIGN KEY (action_id) REFERENCES actions(action_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    user_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    display_name VARCHAR(150) NOT NULL,
    role_id BIGINT UNSIGNED NOT NULL,
    personnel_id BIGINT UNSIGNED NULL,
    student_id BIGINT UNSIGNED NULL,
    must_change_password TINYINT(1) NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role
        FOREIGN KEY (role_id) REFERENCES roles(role_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
    audit_log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    module_code VARCHAR(50) NOT NULL,
    action_code VARCHAR(50) NOT NULL,
    reference_table VARCHAR(100) NULL,
    reference_id BIGINT UNSIGNED NULL,
    detail TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_logs_user_id (user_id),
    INDEX idx_audit_logs_module_action (module_code, action_code),
    CONSTRAINT fk_audit_logs_user
        FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (role_code, role_name, description)
VALUES
    ('admin', 'Admin', 'ผู้ดูแลระบบหลัก จัดการได้ทุกโมดูล'),
    ('officer', 'เจ้าหน้าที่', 'เจ้าหน้าที่ระบบย่อย จัดการเฉพาะโมดูลที่ได้รับมอบหมาย')
ON DUPLICATE KEY UPDATE
    role_name = VALUES(role_name),
    description = VALUES(description),
    is_active = 1;

INSERT INTO roles (role_code, role_name, description)
VALUES
    ('teacher', 'ครู', 'ครูและบุคลากร ใช้งานเมนูตามภาระงานสอน งานเอกสาร และข้อมูลนักเรียนที่เกี่ยวข้อง')
ON DUPLICATE KEY UPDATE
    role_name = VALUES(role_name),
    description = VALUES(description),
    is_active = 1;

INSERT INTO roles (role_code, role_name, description)
VALUES
    ('student', 'นักเรียน', 'นักเรียนเข้าใช้งานข้อมูลส่วนตัว การมาเรียน สุขภาพ ออมทรัพย์ ผลการเรียน และระบบทดสอบที่ได้รับอนุญาต')
ON DUPLICATE KEY UPDATE
    role_name = VALUES(role_name),
    description = VALUES(description),
    is_active = 1;

INSERT INTO actions (action_code, action_name, description, sort_order)
VALUES
    ('view', 'ดูข้อมูล', 'ดูข้อมูลในระบบ', 10),
    ('create', 'เพิ่มข้อมูล', 'เพิ่มข้อมูลใหม่', 20),
    ('update', 'แก้ไขข้อมูล', 'แก้ไขข้อมูลเดิม', 30),
    ('delete', 'ลบข้อมูล', 'ลบข้อมูลตามสิทธิ์', 40),
    ('cancel', 'ยกเลิกรายการ', 'ยกเลิกรายการโดยไม่ลบข้อมูลถาวร', 50),
    ('approve', 'อนุมัติ', 'อนุมัติรายการ', 60),
    ('reject', 'ไม่อนุมัติ', 'ไม่อนุมัติรายการ', 70),
    ('configure', 'ตั้งค่าระบบ', 'ตั้งค่าระบบหรือโมดูล', 80),
    ('manage_users', 'จัดการผู้ใช้', 'เพิ่ม แก้ไข ปิดใช้งานผู้ใช้', 90),
    ('manage_permissions', 'จัดการสิทธิ์', 'กำหนด role และ permission', 100),
    ('report', 'ดูรายงาน', 'ดูรายงานสารสนเทศ', 110),
    ('export', 'ส่งออกข้อมูล', 'ส่งออกข้อมูลเป็นไฟล์', 120),
    ('audit', 'ดูประวัติการทำรายการ', 'ตรวจสอบ audit log', 130)
ON DUPLICATE KEY UPDATE
    action_name = VALUES(action_name),
    description = VALUES(description),
    sort_order = VALUES(sort_order),
    is_active = 1;

INSERT INTO modules (module_code, module_name, description, sort_order)
VALUES
    ('system', 'จัดการระบบ', 'ผู้ใช้ สิทธิ์ ตั้งค่าระบบ และระบบย่อย', 10),
    ('personnel_basic', 'ข้อมูลพื้นฐานครูและบุคลากร', 'ข้อมูลครู บุคลากร ตำแหน่ง และกลุ่มงาน', 20),
    ('planning', 'การวางแผน', 'โครงการ กิจกรรม และเอกสารโครงการ', 30),
    ('finance', 'การเงินและบัญชี', 'งบประมาณ รับเงิน ขอเบิก ขอ ยืม และรายงานการเงิน', 40),
    ('mail', 'ไปรษณีย์', 'รับส่งข้อความและเอกสารภายใน', 50),
    ('meeting_room', 'จองห้องประชุม', 'จอง ตรวจสอบ และอนุมัติการใช้ห้องประชุม', 60),
    ('duty_attendance', 'การปฏิบัติราชการ', 'บันทึกและรายงานการมาปฏิบัติราชการ', 70),
    ('leave', 'การลา', 'ขอลา ตรวจสอบ และอนุมัติการลา', 80),
    ('official_trip', 'การขออนุญาตไปราชการ', 'ขออนุญาตไปราชการและอนุมัติ', 90),
    ('document_cabinet', 'ตู้เอกสาร', 'จัดเก็บ ค้นหา และเผยแพร่เอกสาร', 100),
    ('news_report', 'รายงานข่าว', 'ตั้งหัวข้อ ประเภท และบันทึกข่าว', 110),
    ('education_standard', 'มาตรฐานการศึกษา', 'มาตรฐาน ตัวบ่งชี้ และการเชื่อมโยงโครงการ', 120),
    ('student_basic', 'ข้อมูลพื้นฐานนักเรียน', 'ข้อมูลนักเรียน ประวัติชั้นเรียน และสถานะ', 130),
    ('student_attendance', 'การมาเรียน', 'บันทึกและรายงานการมาเรียน', 140),
    ('student_saving', 'ออมทรัพย์นักเรียน', 'บัญชีออมทรัพย์ ฝาก ถอน และรายงาน', 150),
    ('student_health', 'ตรวจสุขภาพนักเรียน', 'บันทึกและรายงานสุขภาพนักเรียน', 160),
    ('achievement', 'ผลสัมฤทธิ์ทางการเรียน', 'คะแนน O-NET NT LAST และรายงานผลสัมฤทธิ์', 170),
    ('book_register', 'ทะเบียนหนังสือราชการ', 'หนังสือรับ หนังสือส่ง คำสั่ง และเกียรติบัตร', 180),
    ('class_attendance', 'การเข้าชั้นเรียน', 'ตารางสอนและบันทึกการเข้าเรียนรายคาบ', 190),
    ('exam', 'ระบบทดสอบการศึกษา', 'ข้อสอบ ชุดข้อสอบ แบบทดสอบ และผลสอบ', 200),
    ('acting_director', 'ระบบรักษาราชการแทน', 'กำหนดผู้รักษาราชการแทนผู้อำนวยการ', 210)
ON DUPLICATE KEY UPDATE
    module_name = VALUES(module_name),
    description = VALUES(description),
    sort_order = VALUES(sort_order),
    is_active = 1;

INSERT INTO permissions (role_id, module_id, action_id, is_allowed)
SELECT
    r.role_id,
    m.module_id,
    a.action_id,
    1
FROM roles r
CROSS JOIN modules m
CROSS JOIN actions a
WHERE r.role_code = 'admin'
ON DUPLICATE KEY UPDATE
    is_allowed = 1;

INSERT INTO permissions (role_id, module_id, action_id, is_allowed)
SELECT
    r.role_id,
    m.module_id,
    a.action_id,
    1
FROM roles r
JOIN modules m ON m.module_code IN (
    'finance',
    'mail',
    'meeting_room',
    'document_cabinet',
    'news_report',
    'student_basic',
    'student_attendance',
    'student_saving',
    'student_health',
    'book_register'
)
JOIN actions a ON a.action_code IN ('view', 'create', 'update', 'report', 'export')
WHERE r.role_code = 'officer'
ON DUPLICATE KEY UPDATE
    is_allowed = 1;

INSERT INTO permissions (role_id, module_id, action_id, is_allowed)
SELECT
    r.role_id,
    m.module_id,
    a.action_id,
    1
FROM roles r
JOIN modules m ON m.module_code IN (
    'personnel_basic',
    'planning',
    'meeting_room',
    'duty_attendance',
    'leave',
    'official_trip',
    'document_cabinet',
    'news_report',
    'education_standard',
    'student_basic',
    'student_attendance',
    'achievement',
    'class_attendance',
    'exam'
)
JOIN actions a ON (
    (m.module_code IN ('personnel_basic', 'education_standard', 'student_basic') AND a.action_code IN ('view', 'report', 'export'))
    OR (m.module_code IN ('duty_attendance', 'student_attendance', 'achievement', 'class_attendance') AND a.action_code IN ('view', 'create', 'update', 'report', 'export'))
    OR (m.module_code IN ('leave', 'official_trip') AND a.action_code IN ('view', 'create', 'cancel', 'report', 'export'))
    OR (m.module_code IN ('planning', 'meeting_room', 'document_cabinet', 'news_report', 'exam') AND a.action_code IN ('view', 'create', 'update', 'report', 'export'))
)
WHERE r.role_code = 'teacher'
ON DUPLICATE KEY UPDATE
    is_allowed = 1;

INSERT INTO permissions (role_id, module_id, action_id, is_allowed)
SELECT
    r.role_id,
    m.module_id,
    a.action_id,
    1
FROM roles r
JOIN modules m ON m.module_code IN (
    'student_basic',
    'student_attendance',
    'student_saving',
    'student_health',
    'achievement',
    'class_attendance',
    'exam'
)
JOIN actions a ON (
    (m.module_code = 'student_basic' AND a.action_code IN ('view'))
    OR (m.module_code IN ('student_attendance', 'student_saving', 'student_health', 'achievement', 'class_attendance') AND a.action_code IN ('view', 'report'))
    OR (m.module_code = 'exam' AND a.action_code IN ('view', 'create', 'report'))
)
WHERE r.role_code = 'student'
ON DUPLICATE KEY UPDATE
    is_allowed = 1;

-- Testing password uses SHA-256 fallback in includes/auth.php.
-- username: admin
-- password: admin1234
-- After first login, change to password_hash() output and remove fallback if needed.
INSERT INTO users (username, password_hash, display_name, role_id, must_change_password)
SELECT
    'admin',
    SHA2('admin1234', 256),
    'ผู้ดูแลระบบ',
    r.role_id,
    1
FROM roles r
WHERE r.role_code = 'admin'
ON DUPLICATE KEY UPDATE
    display_name = VALUES(display_name),
    role_id = VALUES(role_id),
    is_active = 1;

INSERT INTO users (username, password_hash, display_name, role_id, must_change_password)
SELECT
    'officer',
    SHA2('officer1234', 256),
    'เจ้าหน้าที่ระบบย่อย',
    r.role_id,
    0
FROM roles r
WHERE r.role_code = 'officer'
ON DUPLICATE KEY UPDATE
    display_name = VALUES(display_name),
    role_id = VALUES(role_id),
    is_active = 1;

INSERT INTO users (username, password_hash, display_name, role_id, must_change_password)
SELECT
    'teacher',
    SHA2('teacher1234', 256),
    'ครูประจำชั้น',
    r.role_id,
    0
FROM roles r
WHERE r.role_code = 'teacher'
ON DUPLICATE KEY UPDATE
    display_name = VALUES(display_name),
    role_id = VALUES(role_id),
    is_active = 1;

INSERT INTO users (username, password_hash, display_name, role_id, student_id, must_change_password)
SELECT
    'student',
    SHA2('student1234', 256),
    'นักเรียนทดสอบ',
    r.role_id,
    1,
    0
FROM roles r
WHERE r.role_code = 'student'
ON DUPLICATE KEY UPDATE
    display_name = VALUES(display_name),
    role_id = VALUES(role_id),
    student_id = VALUES(student_id),
    is_active = 1;
