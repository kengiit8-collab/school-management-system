# คู่มือ Data Dictionary ระบบ SMSS

เอกสารนี้ใช้ประกอบไฟล์ `SMSS_data_dictionary.csv` เพื่ออธิบายวิธีอ่านพจนานุกรมข้อมูล มาตรฐานการตั้งชื่อ และแนวทางนำไปออกแบบฐานข้อมูลสำหรับเขียนโปรแกรมระบบ SMSS

## 1. สรุปภาพรวม

- จำนวน Entity: 59 ตาราง
- จำนวน Field: 287 รายการ
- Primary Key: 59 รายการ
- Foreign Key: 81 รายการ
- Unique Key: 7 รายการ

## 2. ความหมายของคอลัมน์ใน Data Dictionary

| คอลัมน์ | ความหมาย | วิธีใช้ |
|---|---|---|
| Entity | ชื่อตารางหรือกลุ่มข้อมูล | ใช้เป็นชื่อตารางในฐานข้อมูล |
| Field | ชื่อฟิลด์ | ใช้เป็นชื่อคอลัมน์ |
| Data Type | ชนิดข้อมูล | ใช้กำหนดชนิดคอลัมน์ เช่น BIGINT, VARCHAR, DATE |
| Key | ชนิดคีย์ | PK = คีย์หลัก, FK = คีย์นอก, UQ = ห้ามซ้ำ |
| Required | จำเป็นต้องกรอกหรือไม่ | Yes ควรเป็น NOT NULL, No อนุญาตให้ว่าง |
| Description | คำอธิบายข้อมูล | ใช้สื่อสารกับผู้พัฒนาและผู้ตรวจระบบ |
| Example | ตัวอย่างข้อมูล | ใช้ทดสอบความเข้าใจและ seed data |

## 3. มาตรฐานการตั้งชื่อ

- ชื่อตารางใช้ภาษาอังกฤษตัวพิมพ์เล็กแบบ snake_case เช่น `student_class_histories`
- ชื่อฟิลด์ใช้ snake_case เช่น `created_at`, `student_id`, `approval_status`
- ฟิลด์รหัสหลักใช้รูปแบบ `<entity>_id` เช่น `student_id`, `project_id`
- ฟิลด์ที่อ้างอิงตารางอื่นควรตั้งชื่อให้เห็นความสัมพันธ์ เช่น `personnel_id`, `subject_id`
- ฟิลด์สถานะควรใช้ชื่อ `status` หรือชื่อเฉพาะ เช่น `approval_status`, `is_active`
- ฟิลด์วันที่และเวลาใช้ suffix เช่น `_date`, `_at`, `_datetime`

## 4. แนวทางกำหนด Data Type

| Data Type | ใช้กับข้อมูล | ตัวอย่าง |
|---|---|---|
| BIGINT | รหัสข้อมูล/คีย์หลัก | `student_id` |
| VARCHAR(n) | ข้อความสั้น | `first_name`, `status` |
| TEXT | ข้อความยาว | `detail`, `comment` |
| DATE | วันที่อย่างเดียว | `start_date` |
| DATETIME | วันและเวลา | `created_at`, `submitted_at` |
| DECIMAL(p,s) | จำนวนเงิน คะแนน น้ำหนัก ส่วนสูง | `amount`, `score` |
| INT | จำนวนเต็มขนาดทั่วไป | `period_no`, `duration_minutes` |
| BOOLEAN | จริง/เท็จ | `is_active`, `is_correct` |

## 5. กลุ่ม Entity

### แกนระบบและสิทธิ์

| Entity | คำอธิบาย | จำนวน Field | PK | FK |
|---|---|---:|---|---:|
| `users` | บัญชีผู้ใช้งานระบบ | 7 | `user_id` | 3 |
| `roles` | บทบาทผู้ใช้ | 2 | `role_id` | 0 |
| `permissions` | สิทธิ์การใช้งานรายโมดูล | 4 | `permission_id` | 1 |
| `modules` | ข้อมูลโมดูลของระบบ | 4 | `module_id` | 0 |
| `module_officers` | เจ้าหน้าที่ประจำระบบย่อย | 4 | `module_officer_id` | 2 |
| `audit_logs` | ประวัติการทำรายการ | 7 | `audit_log_id` | 1 |

### ข้อมูลบุคลากร

| Entity | คำอธิบาย | จำนวน Field | PK | FK |
|---|---|---:|---|---:|
| `personnel` | ข้อมูลครูและบุคลากร | 7 | `personnel_id` | 2 |
| `departments` | กลุ่มงานหรือฝ่าย | 3 | `department_id` | 1 |
| `positions` | ตำแหน่งบุคลากร | 3 | `position_id` | 0 |
| `acting_directors` | ข้อมูลรักษาราชการแทน | 5 | `acting_id` | 1 |

### ข้อมูลนักเรียน

| Entity | คำอธิบาย | จำนวน Field | PK | FK |
|---|---|---:|---|---:|
| `students` | ข้อมูลนักเรียน | 7 | `student_id` | 0 |
| `class_rooms` | ห้องเรียนในแต่ละปีการศึกษา | 5 | `class_room_id` | 2 |
| `student_class_histories` | ประวัติชั้นเรียนของนักเรียน | 5 | `history_id` | 3 |

### แผน มาตรฐาน และงบประมาณ

| Entity | คำอธิบาย | จำนวน Field | PK | FK |
|---|---|---:|---|---:|
| `academic_years` | ปีการศึกษาและปีงบประมาณ | 4 | `year_id` | 0 |
| `education_standards` | มาตรฐานการศึกษา | 3 | `standard_id` | 0 |
| `education_indicators` | ตัวบ่งชี้มาตรฐาน | 3 | `indicator_id` | 1 |
| `projects` | โครงการของสถานศึกษา | 6 | `project_id` | 3 |
| `activities` | กิจกรรมภายใต้โครงการ | 5 | `activity_id` | 2 |
| `project_documents` | เอกสารแนบโครงการ | 3 | `project_document_id` | 2 |
| `budgets` | งบประมาณที่ได้รับจัดสรร | 5 | `budget_id` | 2 |
| `money_types` | ประเภทเงิน | 4 | `money_type_id` | 1 |
| `expense_items` | รายการจ่าย | 3 | `expense_item_id` | 0 |
| `finance_transactions` | รายการรับจ่ายเงิน | 6 | `transaction_id` | 1 |
| `payment_requests` | คำขอเบิกหรือขอยืมเงิน | 6 | `payment_request_id` | 2 |

### งานอนุมัติและงานบุคลากร

| Entity | คำอธิบาย | จำนวน Field | PK | FK |
|---|---|---:|---|---:|
| `approval_requests` | คำขออนุมัติกลาง | 5 | `approval_request_id` | 0 |
| `approval_steps` | ขั้นตอนการอนุมัติ | 7 | `approval_step_id` | 2 |
| `leave_requests` | คำขอลา | 6 | `leave_id` | 1 |
| `leave_balances` | วันลาสะสม | 5 | `leave_balance_id` | 2 |
| `official_trip_requests` | คำขออนุญาตไปราชการ | 7 | `trip_id` | 1 |
| `room_bookings` | รายการจองห้องประชุม | 6 | `booking_id` | 2 |
| `rooms` | ข้อมูลห้องประชุม | 4 | `room_id` | 0 |
| `booking_approvals` | ผลการอนุมัติการจองห้อง | 5 | `booking_approval_id` | 2 |

### เอกสาร ข่าว และสารบรรณ

| Entity | คำอธิบาย | จำนวน Field | PK | FK |
|---|---|---:|---|---:|
| `attachments` | ไฟล์แนบกลาง | 8 | `attachment_id` | 1 |
| `documents` | เอกสารในตู้เอกสาร | 6 | `document_id` | 2 |
| `cabinets` | ตู้เอกสาร | 5 | `cabinet_id` | 2 |
| `drawers` | ลิ้นชักเอกสาร | 3 | `drawer_id` | 1 |
| `folders` | แฟ้มเอกสาร | 3 | `folder_id` | 1 |
| `mail_messages` | ไปรษณีย์ภายใน | 5 | `mail_id` | 1 |
| `mail_recipients` | ผู้รับไปรษณีย์ | 4 | `mail_recipient_id` | 2 |
| `news` | ข่าวหรือรายงานข่าว | 6 | `news_id` | 2 |
| `news_topics` | หัวข้อข่าว | 3 | `topic_id` | 0 |
| `news_categories` | ประเภทข่าว | 3 | `category_id` | 1 |
| `book_registers` | ทะเบียนหนังสือราชการ | 7 | `book_id` | 0 |
| `book_attachments` | ไฟล์แนบหนังสือราชการ | 3 | `book_attachment_id` | 2 |

### การเรียน สุขภาพ และออมทรัพย์

| Entity | คำอธิบาย | จำนวน Field | PK | FK |
|---|---|---:|---|---:|
| `attendance_daily` | การมาเรียนรายวัน | 5 | `attendance_id` | 2 |
| `class_attendance` | การเข้าชั้นเรียนรายคาบ | 6 | `class_attendance_id` | 3 |
| `subjects` | รายวิชา | 4 | `subject_id` | 0 |
| `teaching_schedules` | ตารางสอน | 6 | `schedule_id` | 3 |
| `student_savings` | บัญชีออมทรัพย์นักเรียน | 4 | `saving_account_id` | 1 |
| `saving_transactions` | รายการฝากถอน | 5 | `saving_txn_id` | 1 |
| `health_records` | ประวัติการตรวจสุขภาพ | 6 | `health_id` | 1 |
| `achievements` | ผลสัมฤทธิ์ทางการเรียน | 6 | `achievement_id` | 3 |

### ระบบทดสอบการศึกษา

| Entity | คำอธิบาย | จำนวน Field | PK | FK |
|---|---|---:|---|---:|
| `exams` | แบบทดสอบ | 6 | `exam_id` | 1 |
| `exam_sets` | ชุดข้อสอบ | 3 | `exam_set_id` | 1 |
| `questions` | คลังข้อสอบ | 5 | `question_id` | 2 |
| `exam_questions` | ข้อสอบที่อยู่ในชุดข้อสอบ | 4 | `exam_question_id` | 2 |
| `exam_choices` | ตัวเลือกของข้อสอบ | 4 | `choice_id` | 1 |
| `exam_results` | ผลการสอบ | 6 | `result_id` | 2 |
| `exam_answers` | คำตอบของนักเรียน | 5 | `answer_id` | 3 |

## 6. วิธีนำไปใช้เขียนโปรแกรม

1. เริ่มสร้างตารางจากกลุ่มแกนระบบและตารางอ้างอิงก่อน เช่น users, roles, modules, departments, positions, academic_years
2. สร้างตารางข้อมูลหลัก เช่น personnel, students, projects, subjects
3. สร้างตารางธุรกรรม เช่น leave_requests, finance_transactions, attendance_daily, exam_results
4. สร้างตาราง workflow กลาง เช่น approval_requests และ approval_steps
5. เพิ่ม constraint เช่น primary key, foreign key, unique key และ not null
6. เพิ่ม field มาตรฐานในระบบจริง เช่น created_by, created_at, updated_by, updated_at, deleted_at ตามความจำเป็น

## 7. Checklist ก่อนออกแบบฐานข้อมูลจริง

- ทุก entity ต้องมี primary key
- FK ทุกตัวต้องมีตารางปลายทางรองรับ
- ฟิลด์ Required = Yes ควรกำหนด NOT NULL
- ฟิลด์สถานะต้องกำหนดค่าที่เป็นไปได้ เช่น pending, approved, rejected, active, inactive
- ข้อมูลเงินและคะแนนไม่ควรใช้ FLOAT ให้ใช้ DECIMAL
- ตารางที่เก็บเอกสารควรแยก metadata กับไฟล์จริง
- ตารางอนุมัติควรเก็บผู้อนุมัติ เวลาอนุมัติ ความเห็น และผลการพิจารณา
- ตารางธุรกรรมสำคัญ เช่น การเงิน การลา การสอบ ควรมี audit log

## 8. ข้อควรระวัง

- อย่าใช้ชื่อนักเรียนหรือชื่อบุคลากรเป็น key หลัก เพราะอาจซ้ำและเปลี่ยนแปลงได้
- อย่าลบข้อมูลธุรกรรมสำคัญออกถาวร ควรใช้สถานะยกเลิกหรือ soft delete
- ควรแยกสิทธิ์ผู้ดูแลระบบหลักกับเจ้าหน้าที่ระบบย่อย
- เอกสารแนบควรตรวจชนิดไฟล์ ขนาดไฟล์ และสิทธิ์การเข้าถึง
- ระบบสอบและการเงินควรมี log ละเอียดกว่าระบบข้อมูลทั่วไป

## 9. ไฟล์ที่เกี่ยวข้อง

- `SMSS_data_dictionary.csv`: ตาราง data dictionary ฉบับละเอียด
- `SMSS_system_design.md`: เอกสารวิเคราะห์ระบบ DFD และ ERD
- `คู่มือ_Data_Dictionary_SMSS.docx`: คู่มือฉบับ Word
## 10. สถานะ implementation ล่าสุด: บทบาทครู

ระบบใช้งานจริงเพิ่ม role `teacher` ใน schema seed พร้อม user ทดสอบ `teacher / teacher1234`

บทบาทครูใช้ข้อมูลจากตารางหลัก `roles`, `users`, `modules`, `actions`, `permissions`, และ `audit_logs` โดย `users.personnel_id` รองรับการเชื่อมกับตารางบุคลากรเมื่อพัฒนาโมดูลธุรกรรมรายบุคคลต่อไป

เมนูครูเปิดใช้งาน 14 module ตามเอกสารออกแบบระบบ ได้แก่ งานบุคลากร งานแผน ห้องประชุม ปฏิบัติราชการ การลา ไปราชการ ตู้เอกสาร ข่าว มาตรฐานการศึกษา ข้อมูลนักเรียน การมาเรียน ผลสัมฤทธิ์ การเข้าชั้นเรียน และระบบทดสอบการศึกษา

## 11. สถานะ implementation ล่าสุด: บทบาทนักเรียน

ระบบใช้งานจริงเพิ่ม role `student` ใน schema seed พร้อม user ทดสอบ `student / student1234`

บทบาทนักเรียนใช้ข้อมูลจากตารางหลัก `roles`, `users`, `modules`, `actions`, `permissions`, และ `audit_logs` โดย `users.student_id` รองรับการเชื่อมกับตาราง `students` เมื่อพัฒนาโมดูลข้อมูลรายบุคคลต่อไป

เมนูนักเรียนเปิดใช้งาน 7 module ตามเอกสารออกแบบระบบ ได้แก่ ข้อมูลนักเรียน การมาเรียน ออมทรัพย์นักเรียน ตรวจสุขภาพนักเรียน ผลสัมฤทธิ์ การเข้าชั้นเรียน และระบบทดสอบการศึกษา
