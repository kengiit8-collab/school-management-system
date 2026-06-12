# วิธีติดตั้งและทดสอบ SMSS Krukeng บน MAMP

ระบบนี้เปิดใช้งานบทบาทหลักแล้ว 4 ส่วน:

- Admin: จัดการระบบ ผู้ใช้ สิทธิ์ โมดูล และ audit logs
- เจ้าหน้าที่: เข้าเมนูระบบย่อยตาม permission ที่ได้รับ
- ครู: เข้าเมนูงานครูตามเอกสารออกแบบระบบ เช่น การลา ไปราชการ นักเรียน การเข้าเรียน ผลสัมฤทธิ์ และงานเอกสาร
- นักเรียน: เข้าเมนูข้อมูลส่วนตัว การมาเรียน สุขภาพ ออมทรัพย์ ผลการเรียน การเข้าชั้นเรียน และระบบทดสอบ

ทุกหน้าใช้ฟอนต์ TH Sarabun ผ่าน `assets/style.css`

## หมายเหตุความปลอดภัย

ข้อมูลบัญชีทดสอบ ค่าเชื่อมต่อฐานข้อมูล ชื่อตาราง และรายละเอียดเชิงเทคนิคให้เก็บไว้ในคู่มือสำหรับผู้ดูแลเท่านั้น ไม่ควรนำไปแสดงบนหน้าเว็บที่ผู้ใช้ทั่วไปหรือผู้ใช้งานตามบทบาทเห็นได้ หน้าเว็บใช้งานจริงจะแสดงเฉพาะข้อความที่จำเป็นต่อการใช้งาน เช่น ช่องกรอกข้อมูลเข้าสู่ระบบ สถานะงาน และผลการทำงาน

คู่มือเข้าสู่ระบบแบบอ่านง่ายสำหรับ Admin, เจ้าหน้าที่, ครู และนักเรียนอยู่ที่:

```text
../คู่มือ_การเข้าสู่ระบบ_SMSS.md
```

## 1. ค่า MAMP

```text
MAMP Path: C:\MAMP
Database user: set in config/config.local.php or SMSS_DB_USERNAME
Database password: set in config/config.local.php or SMSS_DB_PASSWORD
Database name: smsskrukeng
URL: http://localhost/krukeng/smsskrukeng/
```

ไฟล์ตั้งค่าอยู่ที่:

```text
config/config.php
```

Local credentials should be stored in `config/config.local.php`. Copy `config/config.local.example.php` to `config/config.local.php` and edit it for your machine. The local file is ignored by Git.

## 2. สร้างฐานข้อมูล

ถ้ายังไม่มีฐานข้อมูล ให้รันไฟล์นี้ใน phpMyAdmin หรือ MySQL client:

```text
database/schema_admin.sql
```

ไฟล์นี้สร้างและ seed:

- database `smsskrukeng`
- ตาราง `roles`, `modules`, `actions`, `permissions`, `users`, `audit_logs`
- 21 modules
- 13 actions
- role `admin` พร้อม permission ครบทุกโมดูล
- role `officer` พร้อม permission สำหรับงานเจ้าหน้าที่ 10 โมดูล
- role `teacher` พร้อม permission สำหรับงานครู 14 โมดูล
- role `student` พร้อม permission สำหรับงานนักเรียน 7 โมดูล
- user เริ่มต้น `admin`, `officer`, `teacher`, `student`

## 3. บัญชีทดสอบ

```text
Admin
username: admin
password: admin1234
```

หลัง login ครั้งแรก ระบบจะบังคับให้ admin อัปเดตข้อมูลบัญชีก่อนเข้า Dashboard

```text
เจ้าหน้าที่
username: officer
password: officer1234
```

```text
ครู
username: teacher
password: teacher1234
```

```text
นักเรียน
username: student
password: student1234
```

## 4. URL สำคัญ

```text
หน้าหลัก
http://localhost/krukeng/smsskrukeng/

Login
http://localhost/krukeng/smsskrukeng/login.php

เมนูเจ้าหน้าที่
http://localhost/krukeng/smsskrukeng/officer/index.php

เมนูครู
http://localhost/krukeng/smsskrukeng/teacher/index.php

เมนูนักเรียน
http://localhost/krukeng/smsskrukeng/student/index.php
```

## 5. หน้าที่เปิดใช้งานแล้ว

| หน้า | บทบาท | หน้าที่ |
|---|---|---|
| `index.php` | ทุกคน | หน้าแรก เลือกบทบาท |
| `login.php` | ทุกคน | Login และส่งต่อหน้าแรกตาม role |
| `admin/index.php` | Admin | Dashboard |
| `admin/modules.php` | Admin | ดูโมดูลระบบ |
| `admin/permissions.php` | Admin | ตรวจสิทธิ์ Admin |
| `admin/users.php` | Admin | เพิ่ม/ปิดเปิดผู้ใช้ได้ครบ Admin, Officer, Teacher และ Student โดย Student รองรับ `student_id` |
| `admin/audit_logs.php` | Admin | ดูประวัติการทำงาน |
| `admin/change_password.php` | Admin | อัปเดตข้อมูลบัญชี |
| `officer/index.php` | Admin/เจ้าหน้าที่ | เมนูเจ้าหน้าที่ตาม permission |
| `officer/module.php` | Admin/เจ้าหน้าที่ | รายละเอียดโมดูลและ action ที่ได้รับสิทธิ์ |
| `teacher/index.php` | Admin/ครู | เมนูครูตาม permission |
| `teacher/module.php` | Admin/ครู | รายละเอียดโมดูลครูและ action ที่ได้รับสิทธิ์ |
| `student/index.php` | Admin/นักเรียน | เมนูนักเรียนตาม permission |
| `student/module.php` | Admin/นักเรียน | รายละเอียดโมดูลนักเรียนและ action ที่ได้รับสิทธิ์ |

## 6. หมายเหตุการทำงาน

- หน้าเจ้าหน้าที่ ครู และนักเรียน อ่านเมนูจาก permission ในฐานข้อมูลจริง
- เจ้าหน้าที่ไม่สามารถเข้า `/admin/*` ได้
- ครูไม่สามารถเข้า `/admin/*` หรือ `/officer/*` ได้
- นักเรียนไม่สามารถเข้า `/admin/*`, `/officer/*` หรือ `/teacher/*` ได้
- Admin ที่ยังถูกบังคับอัปเดตข้อมูลบัญชี จะถูกส่งไปหน้า Account Update ก่อนใช้งานหลังบ้าน
- การเปิดหน้า module ของเจ้าหน้าที่ ครู และนักเรียน จะบันทึก audit log ทุกครั้ง
