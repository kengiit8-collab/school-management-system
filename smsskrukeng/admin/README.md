# Admin Permission Design

บทบาทนี้คือผู้ดูแลระบบหลักของ SMSS

## นิยามบทบาท

`Admin = จัดการได้ทุกโมดูล`

Admin ต้องสามารถใช้งานระบบได้ครบทุกส่วน ได้แก่

- ดูข้อมูลทุกโมดูล
- เพิ่มข้อมูล
- แก้ไขข้อมูล
- ลบหรือยกเลิกข้อมูลตามเงื่อนไข
- อนุมัติรายการ
- ตั้งค่าระบบ
- จัดการผู้ใช้และสิทธิ์
- ดูรายงาน
- ส่งออกข้อมูล
- ตรวจประวัติการทำรายการ

## หลักการออกแบบ

ระบบสิทธิ์ใช้แนวคิด Role-Based Access Control หรือ RBAC

```text
users -> roles -> permissions -> modules/actions
```

ความหมาย:

- `users` คือบัญชีเข้าใช้งาน
- `roles` คือบทบาท เช่น Admin, Staff, Teacher, Student
- `modules` คือระบบย่อย เช่น การเงิน, การลา, ข้อมูลนักเรียน
- `actions` คือสิ่งที่ทำได้ เช่น view, create, update, delete, approve
- `permissions` คือสิทธิ์ที่บอกว่าบทบาทใดทำ action ใดใน module ใดได้

## สิทธิ์ของ Admin

Admin ได้สิทธิ์ทุก action ในทุก module

| Action | ความหมาย | Admin |
|---|---|---|
| view | ดูข้อมูล | ได้ |
| create | เพิ่มข้อมูล | ได้ |
| update | แก้ไขข้อมูล | ได้ |
| delete | ลบข้อมูล | ได้ |
| cancel | ยกเลิกรายการ | ได้ |
| approve | อนุมัติ | ได้ |
| reject | ไม่อนุมัติ | ได้ |
| configure | ตั้งค่าระบบ | ได้ |
| manage_users | จัดการผู้ใช้ | ได้ |
| manage_permissions | จัดการสิทธิ์ | ได้ |
| report | ดูรายงาน | ได้ |
| export | ส่งออกข้อมูล | ได้ |
| audit | ดูประวัติการทำรายการ | ได้ |

## ไฟล์ในโฟลเดอร์นี้

| ไฟล์ | หน้าที่ |
|---|---|
| `admin_permissions.json` | รายการโมดูลและ action สำหรับ Admin |
| `admin_permissions.sql` | SQL สำหรับสร้างตารางแกนกลางและ seed Admin |
| `admin_permission_matrix.md` | ตารางสิทธิ์ Admin แบบอ่านง่าย |

## วิธีนำไปใช้ต่อ

1. สร้างฐานข้อมูล MySQL
2. รันไฟล์ `admin_permissions.sql`
3. ตรวจว่ามี role `Admin`
4. ตรวจว่า Admin มี permission ครบทุก module และทุก action
5. ตอนเขียนโปรแกรม ให้ตรวจสิทธิ์จากตาราง `permissions`

ตัวอย่าง logic:

```php
if (hasPermission($userId, 'student_basic', 'update')) {
    // ให้แก้ไขข้อมูลนักเรียนได้
}
```

สำหรับ Admin ฟังก์ชัน `hasPermission()` ควรได้ผลเป็น `true` ในทุกโมดูลและทุก action ที่อยู่ในระบบ

