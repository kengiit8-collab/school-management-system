# ระบบบริหารจัดการสถานศึกษา SMSS

โปรเจกต์นี้เป็นระบบบริหารจัดการสถานศึกษาแบบ PHP/MySQL สำหรับทดลองและพัฒนาต่อยอด รองรับการเข้าสู่ระบบตามบทบาทผู้ใช้งาน ได้แก่ ผู้ดูแลระบบ เจ้าหน้าที่ ครู และนักเรียน

## ความสามารถหลัก

- เข้าสู่ระบบและแยกหน้าใช้งานตามบทบาทผู้ใช้
- ผู้ดูแลระบบจัดการผู้ใช้ โมดูล สิทธิ์การใช้งาน และประวัติการทำงานได้
- เจ้าหน้าที่ ครู และนักเรียนเห็นเมนูตามสิทธิ์ที่กำหนดในฐานข้อมูล
- มีระบบบันทึก audit log สำหรับเหตุการณ์สำคัญ
- มี CSRF token ในฟอร์มที่เปลี่ยนแปลงข้อมูล
- มีไฟล์โครงสร้างฐานข้อมูลและข้อมูลเริ่มต้นที่ `smsskrukeng/database/schema_admin.sql`

## โครงสร้างโปรเจกต์

```text
school-management-system/
  smsskrukeng/
    admin/
    assets/
    config/
    database/
    includes/
    officer/
    student/
    teacher/
    index.php
    login.php
    logout.php
  README.md
  SECURITY.md
```

## สิ่งที่ต้องมี

- PHP 8.1 ขึ้นไป และเปิดใช้งาน `mysqli`
- MySQL หรือ MariaDB
- Web server เช่น Apache, MAMP, XAMPP หรือ Laragon

## วิธีติดตั้งบนเครื่อง local

1. คัดลอกไฟล์ตัวอย่าง config

```text
smsskrukeng/config/config.local.example.php
```

เป็นไฟล์

```text
smsskrukeng/config/config.local.php
```

2. แก้ไข `config.local.php` ให้ตรงกับฐานข้อมูลและ URL ในเครื่องของคุณ
3. นำเข้าไฟล์ฐานข้อมูล `smsskrukeng/database/schema_admin.sql` ใน MySQL หรือ phpMyAdmin
4. เปิดระบบผ่าน browser เช่น

```text
http://localhost/krukeng/smsskrukeng/
```

## บัญชีทดสอบเริ่มต้น

บัญชีต่อไปนี้มีไว้สำหรับการทดสอบในเครื่อง local เท่านั้น

| บทบาท | Username | Password |
| --- | --- | --- |
| ผู้ดูแลระบบ | `admin` | `admin1234` |
| เจ้าหน้าที่ | `officer` | `officer1234` |
| ครู | `teacher` | `teacher1234` |
| นักเรียน | `student` | `student1234` |

ควรเปลี่ยนรหัสผ่านทั้งหมดทันทีเมื่อใช้งานนอกเครื่องทดสอบ

## การตั้งค่า

ไฟล์ `smsskrukeng/config/config.php` เป็นไฟล์หลักที่อ่านค่าจาก environment variables และจะอ่านค่าทับจาก `smsskrukeng/config/config.local.php` หากมีไฟล์นี้อยู่

Environment variables ที่รองรับ:

- `SMSS_APP_NAME`
- `SMSS_BASE_URL`
- `SMSS_TIMEZONE`
- `SMSS_DB_HOST`
- `SMSS_DB_PORT`
- `SMSS_DB_DATABASE`
- `SMSS_DB_USERNAME`
- `SMSS_DB_PASSWORD`
- `SMSS_DB_CHARSET`

ไฟล์ `config.local.php` ถูกใส่ไว้ใน `.gitignore` แล้ว จึงไม่ควรอัปโหลดขึ้น GitHub เพราะเป็นไฟล์สำหรับเก็บค่าของเครื่อง local เช่น username/password ฐานข้อมูล

## เอกสารเพิ่มเติม

ใน repo มีเอกสารภาษาไทยสำหรับผู้ใช้งานและผู้ดูแลระบบ เช่น คู่มือการเข้าสู่ระบบ คู่มือครู คู่มือนักเรียน คู่มือเจ้าหน้าที่ คู่มือผู้ดูแลระบบ และเอกสารออกแบบระบบ

## หมายเหตุด้านความปลอดภัย

อ่านรายละเอียดเพิ่มเติมได้ที่ `SECURITY.md` ก่อนนำระบบไปใช้งานจริง
