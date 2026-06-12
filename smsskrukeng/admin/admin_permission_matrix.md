# Admin Permission Matrix

Admin คือผู้ดูแลระบบหลัก จึงได้รับสิทธิ์ครบทุกโมดูลและทุก action

## Actions

| Action | ความหมาย |
|---|---|
| view | ดูข้อมูล |
| create | เพิ่มข้อมูล |
| update | แก้ไขข้อมูล |
| delete | ลบข้อมูล |
| cancel | ยกเลิกรายการ |
| approve | อนุมัติ |
| reject | ไม่อนุมัติ |
| configure | ตั้งค่าระบบ |
| manage_users | จัดการผู้ใช้ |
| manage_permissions | จัดการสิทธิ์ |
| report | ดูรายงาน |
| export | ส่งออกข้อมูล |
| audit | ดูประวัติการทำรายการ |

## Matrix

| Module Code | Module Name | Admin Permission |
|---|---|---|
| system | จัดการระบบ | all actions |
| personnel_basic | ข้อมูลพื้นฐานครูและบุคลากร | all actions |
| planning | การวางแผน | all actions |
| finance | การเงินและบัญชี | all actions |
| mail | ไปรษณีย์ | all actions |
| meeting_room | จองห้องประชุม | all actions |
| duty_attendance | การปฏิบัติราชการ | all actions |
| leave | การลา | all actions |
| official_trip | การขออนุญาตไปราชการ | all actions |
| document_cabinet | ตู้เอกสาร | all actions |
| news_report | รายงานข่าว | all actions |
| education_standard | มาตรฐานการศึกษา | all actions |
| student_basic | ข้อมูลพื้นฐานนักเรียน | all actions |
| student_attendance | การมาเรียน | all actions |
| student_saving | ออมทรัพย์นักเรียน | all actions |
| student_health | ตรวจสุขภาพนักเรียน | all actions |
| achievement | ผลสัมฤทธิ์ทางการเรียน | all actions |
| book_register | ทะเบียนหนังสือราชการ | all actions |
| class_attendance | การเข้าชั้นเรียน | all actions |
| exam | ระบบทดสอบการศึกษา | all actions |
| acting_director | ระบบรักษาราชการแทน | all actions |

## เงื่อนไขสำคัญ

- Admin ไม่ควรถูกจำกัดด้วยโมดูล
- Admin ควรมีสิทธิ์เข้าหน้า admin panel ได้
- Admin ควรเห็นเมนูทุกระบบ
- Admin ควรจัดการ role และ permission ของผู้ใช้คนอื่นได้
- การลบข้อมูลสำคัญควรบันทึก audit log เสมอ แม้ผู้ลบเป็น Admin

