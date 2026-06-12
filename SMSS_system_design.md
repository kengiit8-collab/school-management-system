# วิเคราะห์และออกแบบระบบ SMSS

แหล่งข้อมูล: `คู่มือระบบ-SMSS-1.pdf`

## 1. คำแนะนำรูปแบบไฟล์

ควรทำเป็น 3 ไฟล์หลักสำหรับเตรียมเขียนโปรแกรมต่อไป

1. `SMSS_system_design.md` - เอกสารวิเคราะห์ระบบและ DFD ใช้อ่าน แก้ไข และแปลงเป็น PDF ได้ง่าย
2. `SMSS_data_dictionary.csv` - พจนานุกรมข้อมูล เปิดใน Excel/Google Sheets ได้ เหมาะสำหรับแตกเป็นตารางฐานข้อมูล
3. เมื่อต้องส่งอาจารย์หรือแนบรายงาน ให้ export จาก Markdown เป็น `PDF`

เหตุผลที่แนะนำ Markdown + CSV: DFD สามารถเขียนด้วย Mermaid ได้ในไฟล์เดียว ส่วน data dictionary ควรแยกเป็นตารางเพื่อให้แก้ฟิลด์/ชนิดข้อมูล/คีย์หลัก/คีย์นอกได้สะดวกตอนออกแบบฐานข้อมูลจริง

## 2. ภาพรวมระบบ

ระบบ SMSS หรือ School Management Support System เป็นระบบสนับสนุนการบริหารจัดการสถานศึกษา ใช้สำหรับรวมศูนย์ข้อมูลและงานปฏิบัติการของโรงเรียน เช่น ข้อมูลบุคลากร ข้อมูลนักเรียน การวางแผน งบประมาณ งานสารบรรณ การลา การไปราชการ การจองห้องประชุม การมาเรียน สุขภาพนักเรียน ออมทรัพย์นักเรียน ผลสัมฤทธิ์ และระบบทดสอบการศึกษา

จากคู่มือ ระบบเดิมระบุว่าใช้ PHP และ MySQL โดยแบ่งการใช้งานเป็น 2 ส่วน คือ

- ส่วนผู้ใช้ทั่วไป: ครู บุคลากร นักเรียน/ผู้เกี่ยวข้องบางระบบ และผู้บริหาร
- ส่วนจัดการระบบ: ผู้ดูแลระบบและเจ้าหน้าที่ระบบย่อย

## 3. ผู้ใช้งานหลัก

| ผู้ใช้งาน | บทบาท |
|---|---|
| ผู้ดูแลระบบ SMSS | จัดการระบบ ผู้ใช้ สิทธิ์ และตั้งค่าพื้นฐาน |
| ผู้บริหารสถานศึกษา | อนุมัติ ตรวจสอบรายงาน ดูสารสนเทศเพื่อบริหาร |
| ครู/บุคลากร | ใช้งานระบบงานทั่วไป บันทึกข้อมูลตามหน้าที่ ขออนุญาต/ลา/จอง |
| เจ้าหน้าที่ระบบย่อย | ดูแลข้อมูลเฉพาะระบบ เช่น การเงิน นักเรียน เอกสาร ข่าว |
| นักเรียน | ใช้งานบางระบบ เช่น เข้าสอบระบบทดสอบการศึกษา |
| หน่วยงานภายนอก | เกี่ยวข้องกับหนังสือราชการ งบประมาณ หรือข้อมูลรับส่งเอกสาร |

## 4. โมดูลหลักของระบบ

| รหัส | โมดูล | หน้าที่หลัก |
|---|---|---|
| M01 | จัดการระบบ | Login, ผู้ใช้, สิทธิ์, เจ้าหน้าที่ระบบย่อย, ตั้งค่าระบบ |
| M02 | ข้อมูลครูและบุคลากร | เก็บข้อมูลบุคลากร ตำแหน่ง กลุ่มงาน รายงาน Excel |
| M03 | การวางแผน | บันทึกโครงการ กิจกรรม แนบเอกสาร เชื่อมมาตรฐานและการเงิน |
| M04 | การเงินและบัญชี | ตั้งปีงบประมาณ ประเภทเงิน รับเงิน ขอเบิก/ยืม จ่ายเงิน รายงาน |
| M05 | ไปรษณีย์ | รับส่งข้อความและเอกสารภายในสถานศึกษา |
| M06 | จองห้องประชุม | ขอจองห้อง ตรวจสอบ อนุมัติ/ไม่อนุมัติ |
| M07 | การปฏิบัติราชการ | บันทึกการมาปฏิบัติงาน รายงานรายวัน/รายเดือน |
| M08 | การลา | ขออนุญาตลา ตรวจสอบ ให้ความเห็น อนุมัติ รายงานวันลา |
| M09 | ขออนุญาตไปราชการ | ขออนุญาต ผู้บังคับบัญชาให้ความเห็น ผู้อนุมัติอนุมัติ รายงาน |
| M10 | ตู้เอกสาร | จัดเก็บเอกสารกลาง/ส่วนบุคคล ค้นหา ดาวน์โหลด |
| M11 | รายงานข่าว | ตั้งหัวข้อ/ประเภทข่าว บันทึกข่าว แนบไฟล์ รายงานข่าว |
| M12 | มาตรฐานการศึกษา | บันทึกมาตรฐานและตัวบ่งชี้ เชื่อมโยงกับโครงการ |
| M13 | ข้อมูลนักเรียน | ข้อมูลนักเรียน ประวัติชั้นเรียน สถานะ รายงาน Excel |
| M14 | การมาเรียน | บันทึกการมาเรียนปัจจุบัน/ย้อนหลัง รายงานรายวัน ห้อง บุคคล |
| M15 | ออมทรัพย์นักเรียน | ฝาก ถอน ปรับปรุงบัญชี รายงานเงินออม |
| M16 | ตรวจสุขภาพนักเรียน | บันทึกข้อมูลสุขภาพ น้ำหนัก ส่วนสูง รายงานสุขภาพ |
| M17 | ผลสัมฤทธิ์ทางการเรียน | บันทึกคะแนน O-NET/NT/LAST รายงานข้อมูลและกราฟ |
| M18 | ทะเบียนหนังสือราชการ | หนังสือรับ หนังสือส่ง คำสั่ง เกียรติบัตร และไฟล์แนบ |
| M19 | การเข้าชั้นเรียน | ตารางสอน บันทึกเข้าเรียนรายคาบ รายวิชา รายงาน |
| M20 | ระบบทดสอบการศึกษา | ข้อสอบ ชุดข้อสอบ แบบทดสอบ สอบออนไลน์ รายงานผล |
| M21 | รักษาราชการแทน | กำหนดผู้รักษาราชการแทนผู้อำนวยการตามช่วงวันที่ |

### 4.1 ตารางตรวจความครบตามสารบัญคู่มือ

| ส่วนในคู่มือ | สถานะในเอกสารออกแบบ | หมายเหตุ |
|---|---|---|
| 1. SMSS | ครอบคลุม | ใช้เป็นภาพรวมระบบ ผู้ใช้ และโครงสร้างระบบ |
| 2. ส่วนจัดการระบบ | ครอบคลุมใน M01 | รวม Login ผู้ใช้ สิทธิ์ เจ้าหน้าที่ และตั้งค่าระบบ |
| 3. ข้อมูลพื้นฐานครูและบุคลากร | ครอบคลุมใน M02 | เพิ่ม departments และ positions ใน data dictionary แล้ว |
| 4. การวางแผน | ครอบคลุมใน M03 | เชื่อม projects, activities, standards และ finance |
| 5. การเงินและบัญชี | ครอบคลุมใน M04 | เพิ่ม money_types, expense_items, payment_requests |
| 6. ไปรษณีย์ | ครอบคลุมใน M05 | เพิ่ม mail_recipients เพื่อรองรับผู้รับหลายคน |
| 7. จองห้องประชุม | ครอบคลุมใน M06 | เพิ่ม rooms และ booking_approvals |
| 8. การปฏิบัติราชการ | ครอบคลุมใน M07 | ใช้ข้อมูลบุคลากรและรายงาน |
| 9. การลา | ครอบคลุมใน M08 | เพิ่ม leave_balances และ approval workflow |
| 10. ขออนุญาตไปราชการ | ครอบคลุมใน M09 | ใช้ approval workflow กลาง |
| 11. ตู้เอกสาร | ครอบคลุมใน M10 | เพิ่ม cabinets, drawers, folders, attachments |
| 12. รายงานข่าว | ครอบคลุมใน M11 | เพิ่ม news_topics และ news_categories |
| 13. มาตรฐานการศึกษา | ครอบคลุมใน M12 | เพิ่ม education_standards และ education_indicators |
| 14. ข้อมูลพื้นฐานนักเรียน | ครอบคลุมใน M13 | เพิ่ม class_rooms และ student_class_histories |
| 15. การมาเรียน | ครอบคลุมใน M14 | ใช้ attendance_daily |
| 16. ออมทรัพย์นักเรียน | ครอบคลุมใน M15 | ใช้ student_savings และ saving_transactions |
| 17. ตรวจสุขภาพนักเรียน | ครอบคลุมใน M16 | ใช้ health_records |
| 18. ผลสัมฤทธิ์ทางการเรียน | ครอบคลุมใน M17 | ใช้ achievements และ subjects |
| 19. ทะเบียนหนังสือราชการ | ครอบคลุมใน M18 | เพิ่ม book_attachments |
| 20. การเข้าชั้นเรียน | ครอบคลุมใน M19 | เพิ่ม teaching_schedules, subjects, class_attendance |
| 21. ระบบทดสอบการศึกษา | ครอบคลุมใน M20 | เพิ่ม exam_sets, exam_questions, exam_choices, exam_answers |
| 22. ระบบรักษาราชการแทน | ครอบคลุมใน M21 | ใช้ acting_directors |

## 5. DFD Context Diagram

```mermaid
flowchart LR
    Admin[ผู้ดูแลระบบ]
    Staff[ครูและบุคลากร]
    Executive[ผู้บริหาร/ผู้อนุมัติ]
    Student[นักเรียน]
    External[หน่วยงานภายนอก]

    SMSS((ระบบ SMSS))

    Admin -->|ข้อมูลผู้ใช้ สิทธิ์ ตั้งค่าระบบ| SMSS
    Staff -->|ข้อมูลปฏิบัติงาน คำขอ เอกสาร ข่าว ข้อมูลการสอน| SMSS
    Executive -->|คำอนุมัติ ความเห็น การตรวจสอบ| SMSS
    Student -->|ข้อมูลสอบ/การใช้ระบบนักเรียน| SMSS
    External -->|หนังสือราชการ งบประมาณ เอกสารอ้างอิง| SMSS

    SMSS -->|รายงานระบบ/สถานะงาน| Admin
    SMSS -->|ผลการอนุมัติ รายงาน ข้อมูลใช้งาน| Staff
    SMSS -->|สารสนเทศบริหาร รายงานสรุป| Executive
    SMSS -->|ข้อสอบ ผลสอบ ข้อมูลรายบุคคล| Student
    SMSS -->|หนังสือส่ง/หลักฐาน/รายงานที่เกี่ยวข้อง| External
```

## 6. DFD Level 0

```mermaid
flowchart TB
    Admin[ผู้ดูแลระบบ]
    Staff[ครู/บุคลากร]
    Executive[ผู้บริหาร]
    Student[นักเรียน]
    External[หน่วยงานภายนอก]

    P1((1. จัดการระบบและสิทธิ์))
    P2((2. จัดการข้อมูลพื้นฐาน))
    P3((3. บริหารแผนและงบประมาณ))
    P4((4. บริหารงานบุคลากร))
    P5((5. จัดการเอกสารและข่าวสาร))
    P6((6. บริหารข้อมูลนักเรียน))
    P7((7. วัดผลและทดสอบ))
    P8((8. ออกรายงานสารสนเทศ))

    D1[(D1 ผู้ใช้และสิทธิ์)]
    D2[(D2 บุคลากร)]
    D3[(D3 นักเรียน)]
    D4[(D4 แผนงาน/โครงการ)]
    D5[(D5 การเงิน/บัญชี)]
    D6[(D6 คำขอ/การอนุมัติ)]
    D7[(D7 เอกสาร/ข่าว/หนังสือราชการ)]
    D8[(D8 การมาเรียน/เข้าชั้นเรียน)]
    D9[(D9 คะแนน/ข้อสอบ/ผลสอบ)]
    D10[(D10 รายงาน)]
    D11[(D11 ไฟล์แนบ)]
    D12[(D12 ตารางอ้างอิง/ตั้งค่า)]

    Admin --> P1 --> D1
    P1 --> D12
    Admin --> P2
    Staff --> P2
    D12 --> P2
    P2 --> D2
    P2 --> D3

    Staff --> P3
    External --> P3
    D12 --> P3
    P3 --> D4
    P3 --> D5
    P3 --> D11

    Staff --> P4
    Executive --> P4
    D12 --> P4
    P4 --> D6
    P4 --> D2

    Staff --> P5
    External --> P5
    P5 --> D7
    P5 --> D11

    Staff --> P6
    D12 --> P6
    P6 --> D3
    P6 --> D8

    Student --> P7
    Staff --> P7
    D12 --> P7
    P7 --> D9

    D1 --> P8
    D2 --> P8
    D3 --> P8
    D4 --> P8
    D5 --> P8
    D6 --> P8
    D7 --> P8
    D8 --> P8
    D9 --> P8
    D11 --> P8
    D12 --> P8
    P8 --> D10
    P8 --> Admin
    P8 --> Staff
    P8 --> Executive
    P8 --> Student
```

## 7. DFD Level 1: จัดการแผนและงบประมาณ

```mermaid
flowchart LR
    Staff[ครู/เจ้าของโครงการ]
    Finance[เจ้าหน้าที่การเงิน]
    Executive[ผู้บริหาร]
    External[หน่วยงานภายนอก]

    P31((3.1 ตั้งค่าปีงบประมาณ/ประเภทเงิน))
    P32((3.2 บันทึกโครงการและกิจกรรม))
    P33((3.3 รับเงิน/รับจัดสรรงบประมาณ))
    P34((3.4 ขอเบิก/ขอยืม/คืนเงิน))
    P35((3.5 ตรวจสอบและอนุมัติ))
    P36((3.6 รายงานแผนและการเงิน))

    D4[(โครงการ/กิจกรรม)]
    D5[(บัญชีรับ-จ่าย/งบประมาณ)]
    D12[(มาตรฐานการศึกษา)]
    D10[(รายงาน)]

    Finance --> P31 --> D5
    Staff --> P32 --> D4
    D12 --> P32
    External --> P33 --> D5
    Staff --> P34 --> D5
    P34 --> P35
    Executive --> P35 --> D5
    D4 --> P36
    D5 --> P36
    P36 --> D10
    P36 --> Executive
```

## 8. DFD Level 1: งานบุคลากรและการอนุมัติ

```mermaid
flowchart TB
    Staff[ครู/บุคลากร]
    Officer[เจ้าหน้าที่]
    Supervisor[ผู้บังคับบัญชาขั้นต้น]
    Approver[ผู้อนุมัติ/ผู้บริหาร]

    P41((4.1 บันทึกการปฏิบัติราชการ))
    P42((4.2 ขออนุญาตลา))
    P43((4.3 ตรวจสอบวันลา))
    P44((4.4 ให้ความเห็น))
    P45((4.5 อนุมัติ/ไม่อนุมัติ))
    P46((4.6 ขออนุญาตไปราชการ))
    P47((4.7 รายงานบุคลากร))

    D2[(ข้อมูลบุคลากร)]
    D6[(คำขอ/ผลอนุมัติ)]
    D11[(ประวัติการปฏิบัติราชการ)]
    D10[(รายงาน)]

    Officer --> P41 --> D11
    Staff --> P42 --> D6
    Officer --> P43 --> D6
    Supervisor --> P44 --> D6
    Approver --> P45 --> D6
    Staff --> P46 --> D6
    D2 --> P47
    D6 --> P47
    D11 --> P47
    P47 --> D10
```

## 9. DFD Level 1: ข้อมูลนักเรียนและการเรียน

```mermaid
flowchart LR
    Teacher[ครู/ครูประจำชั้น]
    Student[นักเรียน]
    Health[เจ้าหน้าที่สุขภาพ]
    Saving[เจ้าหน้าที่ออมทรัพย์]
    Executive[ผู้บริหาร]

    P61((6.1 จัดการข้อมูลนักเรียน))
    P62((6.2 บันทึกการมาเรียน))
    P63((6.3 บันทึกการเข้าชั้นเรียนรายคาบ))
    P64((6.4 จัดการออมทรัพย์นักเรียน))
    P65((6.5 ตรวจสุขภาพนักเรียน))
    P66((6.6 รายงานนักเรียน))

    D3[(ข้อมูลนักเรียน)]
    D8[(การมาเรียน/เข้าชั้นเรียน)]
    D13[(บัญชีออมทรัพย์นักเรียน)]
    D14[(ประวัติสุขภาพ)]
    D10[(รายงาน)]

    Teacher --> P61 --> D3
    Teacher --> P62 --> D8
    Teacher --> P63 --> D8
    Saving --> P64 --> D13
    Health --> P65 --> D14
    Student --> P66
    D3 --> P66
    D8 --> P66
    D13 --> P66
    D14 --> P66
    P66 --> D10
    P66 --> Executive
```

## 10. Data Dictionary ระดับ Logical

รายละเอียดฉบับแก้ไขในรูปแบบตารางอยู่ในไฟล์ `SMSS_data_dictionary.csv`

| Entity | คำอธิบาย | Primary Key | ตัวอย่างฟิลด์สำคัญ |
|---|---|---|---|
| users | ผู้ใช้งานระบบ | user_id | username, password_hash, role_id, personnel_id, student_id, status |
| roles | บทบาทผู้ใช้ | role_id | role_name, description |
| permissions | สิทธิ์ระบบย่อย | permission_id | module_code, action_code, role_id |
| personnel | ข้อมูลครูและบุคลากร | personnel_id | prefix, first_name, last_name, position_id, department_id, phone |
| students | ข้อมูลนักเรียน | student_id | student_code, first_name, last_name, class_level, room, status |
| academic_years | ปีการศึกษา/ปีงบประมาณ | year_id | year_name, year_type, is_active |
| projects | โครงการ | project_id | project_code, project_name, department_id, budget_year_id, standard_id |
| activities | กิจกรรมในโครงการ | activity_id | project_id, activity_name, budget_amount, responsible_person_id |
| budgets | ข้อมูลงบประมาณ | budget_id | budget_year_id, money_type_id, allocated_amount, balance_amount |
| finance_transactions | รายการรับจ่ายเงิน | transaction_id | transaction_type, money_type_id, amount, document_no, transaction_date |
| leave_requests | คำขอลา | leave_id | requester_id, leave_type, start_date, end_date, status |
| official_trip_requests | คำขอไปราชการ | trip_id | requester_id, destination, purpose, start_date, end_date, status |
| room_bookings | การจองห้องประชุม | booking_id | room_id, requester_id, start_datetime, end_datetime, approval_status |
| mail_messages | ไปรษณีย์ภายใน | mail_id | sender_id, subject, body, sent_at |
| documents | ตู้เอกสาร/ไฟล์แนบ | document_id | cabinet_id, folder_id, title, file_path, visibility |
| news | รายงานข่าว | news_id | topic_id, category_id, title, detail, attachment_path |
| attendance_daily | การมาเรียนรายวัน | attendance_id | student_id, attendance_date, status, recorder_id |
| class_attendance | การเข้าชั้นเรียนรายคาบ | class_attendance_id | student_id, subject_id, period_no, status, teacher_id |
| student_savings | บัญชีออมทรัพย์นักเรียน | saving_account_id | student_id, balance, status |
| saving_transactions | รายการฝากถอน | saving_txn_id | saving_account_id, txn_type, amount, txn_date |
| health_records | ตรวจสุขภาพนักเรียน | health_id | student_id, check_date, weight, height, note |
| achievements | ผลสัมฤทธิ์ทางการเรียน | achievement_id | student_id, exam_type, subject_id, score, year_id |
| book_registers | ทะเบียนหนังสือราชการ | book_id | book_type, register_no, title, from_org, to_org, register_date |
| exams | แบบทดสอบ | exam_id | exam_name, subject_id, duration_minutes, pass_score, status |
| questions | ข้อสอบ | question_id | subject_id, standard_id, question_text, correct_answer |
| exam_results | ผลสอบ | result_id | exam_id, student_id, score, started_at, submitted_at |
| acting_directors | รักษาราชการแทน | acting_id | personnel_id, start_date, end_date, authority_note |

## 11. ข้อเสนอแนะก่อนเริ่มเขียนโปรแกรม

1. ควรเริ่มจากระบบแกนกลางก่อน ได้แก่ users, roles, permissions, personnel, students, academic_years
2. จากนั้นทำโมดูลที่ระบบอื่นใช้ร่วม ได้แก่ เอกสารแนบ รายงาน การอนุมัติ และการตั้งค่าระบบย่อย
3. โมดูลการเงิน การสอบออนไลน์ และการเข้าชั้นเรียนควรแยกพัฒนาเป็นช่วงหลัง เพราะมีเงื่อนไขและความเสี่ยงด้านข้อมูลสูงกว่า
4. ฐานข้อมูลควรใช้รหัสกลาง เช่น `personnel_id`, `student_id`, `year_id`, `department_id` เพื่อให้ทุกโมดูลเชื่อมกันได้
5. ควรเก็บประวัติการแก้ไขและผู้บันทึก เช่น `created_by`, `created_at`, `updated_by`, `updated_at` ในทุกตารางสำคัญ

## 12. ผลการตรวจละเอียดและข้อปรับปรุง

หลังตรวจเทียบกับคู่มือ พบว่าเอกสารออกแบบเดิมครอบคลุมโมดูลหลักครบ แต่ควรเพิ่มรายละเอียดเชิงฐานข้อมูลก่อนเริ่มเขียนโปรแกรมจริง ดังนี้

| เรื่องที่ตรวจ | ผลตรวจ | ข้อปรับปรุง |
|---|---|---|
| โมดูลระบบ | ครอบคลุมงานตามสารบัญคู่มือครบ 21 กลุ่มงานหลัก และรวมส่วนจัดการระบบไว้ใน M01 | ควรแยกงานจัดการระบบเป็นแกนกลางของทุกโมดูล |
| DFD Context | ใช้ได้ เห็น external entity หลักครบ | ควรเน้นว่าผู้บริหารเป็นทั้งผู้ดูรายงานและผู้อนุมัติ |
| DFD Level 0 | ใช้ได้สำหรับภาพรวม | ควรเพิ่ม data store กลาง เช่น เอกสารแนบ ตารางอ้างอิง และ log การอนุมัติ |
| Data Dictionary | มี entity หลักแล้ว | ต้องเพิ่มตารางแม่และตารางกลางที่ FK อ้างถึง เช่น departments, subjects, rooms, money_types |
| ความพร้อมเขียนโปรแกรม | พร้อมระดับวิเคราะห์ระบบ | ก่อน coding ควรทำ ERD และกำหนด API/หน้าจอรายโมดูล |

## 13. ตารางข้อมูลเพิ่มเติมที่ควรมี

กลุ่มตารางที่ควรเพิ่มเพื่อให้ฐานข้อมูลสมบูรณ์ขึ้น

| กลุ่ม | ตารางที่ควรมี | เหตุผล |
|---|---|---|
| แกนระบบ | modules, module_officers, audit_logs | ใช้ควบคุมสิทธิ์รายโมดูลและตรวจสอบประวัติการทำงาน |
| ข้อมูลบุคลากร | departments, positions | ใช้เป็นตารางอ้างอิงของบุคลากรและโครงการ |
| ข้อมูลนักเรียน | class_rooms, student_class_histories | ใช้เก็บประวัติการเลื่อนชั้น/ย้ายห้อง |
| แผนและมาตรฐาน | education_standards, education_indicators, project_documents | ใช้เชื่อมโครงการกับมาตรฐานการศึกษา |
| การเงิน | money_types, expense_items, payment_requests | ใช้แยกประเภทเงิน รายการจ่าย และคำขอเบิก/ยืม |
| การอนุมัติ | approval_requests, approval_steps | ใช้เป็น workflow กลางของการลา ไปราชการ จองห้อง และการเงิน |
| เอกสาร | attachments, cabinets, drawers, folders | ใช้รวมไฟล์แนบและตู้เอกสารให้ค้นหาได้ |
| วิชาการ | subjects, teaching_schedules | ใช้กับผลสัมฤทธิ์ การเข้าชั้นเรียน และการทดสอบ |
| ระบบสอบ | exam_sets, exam_questions, exam_choices, exam_answers | ใช้สร้างข้อสอบ ชุดข้อสอบ และคำตอบนักเรียน |

## 14. ERD ระดับภาพรวม

```mermaid
erDiagram
    roles ||--o{ users : has
    personnel ||--o| users : maps_to
    students ||--o| users : maps_to
    departments ||--o{ personnel : includes
    positions ||--o{ personnel : assigns
    modules ||--o{ permissions : controls
    roles ||--o{ permissions : grants
    modules ||--o{ module_officers : has
    personnel ||--o{ module_officers : works_as

    students ||--o{ student_class_histories : has
    class_rooms ||--o{ student_class_histories : contains
    students ||--o{ attendance_daily : records
    students ||--o{ class_attendance : records
    subjects ||--o{ class_attendance : uses
    personnel ||--o{ teaching_schedules : teaches
    subjects ||--o{ teaching_schedules : scheduled
    class_rooms ||--o{ teaching_schedules : for_room

    education_standards ||--o{ education_indicators : contains
    education_standards ||--o{ projects : references
    projects ||--o{ activities : contains
    activities ||--o{ payment_requests : funds
    money_types ||--o{ budgets : classifies
    money_types ||--o{ finance_transactions : classifies

    personnel ||--o{ leave_requests : requests
    personnel ||--o{ official_trip_requests : requests
    personnel ||--o{ room_bookings : requests
    rooms ||--o{ room_bookings : booked
    approval_requests ||--o{ approval_steps : contains

    cabinets ||--o{ drawers : contains
    drawers ||--o{ folders : contains
    folders ||--o{ documents : stores
    documents ||--o{ attachments : has
    book_registers ||--o{ attachments : has
    news ||--o{ attachments : has

    exams ||--o{ exam_sets : uses
    exam_sets ||--o{ exam_questions : contains
    questions ||--o{ exam_questions : selected
    questions ||--o{ exam_choices : has
    exams ||--o{ exam_results : produces
    students ||--o{ exam_results : takes
```

## 15. CRUD Matrix เบื้องต้น

| โมดูล | Create | Read | Update | Delete/Cancel |
|---|---|---|---|---|
| จัดการระบบ | ผู้ใช้ สิทธิ์ เจ้าหน้าที่ | ผู้ใช้ สิทธิ์ log | แก้สิทธิ์ สถานะ | ปิดใช้งานผู้ใช้ |
| ข้อมูลบุคลากร | บุคลากร ตำแหน่ง กลุ่มงาน | รายชื่อ/รายงาน | แก้ประวัติ | ปิดสถานะ |
| ข้อมูลนักเรียน | นักเรียน ประวัติชั้นเรียน | รายชื่อ/รายงาน | เลื่อนชั้น ย้ายห้อง เปลี่ยนสถานะ | จบ/ย้าย/ออก |
| การวางแผน | โครงการ กิจกรรม เอกสารแนบ | แผนงาน/รายงาน | แก้โครงการ/กิจกรรม | ยกเลิกโครงการ |
| การเงิน | รับเงิน ขอเบิก ขอ ยืม จ่ายเงิน | ทะเบียนรับจ่าย | แก้รายการตามสิทธิ์ | ยกเลิกรายการโดยมีเหตุผล |
| การลา | คำขอลา | ประวัติวันลา | ตรวจสอบ/ให้ความเห็น/อนุมัติ | ยกเลิกคำขอ |
| ไปราชการ | คำขอไปราชการ | รายการคำขอ | ให้ความเห็น/อนุมัติ | ยกเลิกคำขอ |
| จองห้องประชุม | รายการจอง | ตารางจอง | อนุมัติ/แก้ไขเวลา | ยกเลิกการจอง |
| เอกสาร/ข่าว | เอกสาร ข่าว ไฟล์แนบ | ค้นหา/ดาวน์โหลด | แก้หัวข้อ/รายละเอียด | ลบตามสิทธิ์ |
| การมาเรียน | บันทึกมาเรียน | รายวัน/ห้อง/บุคคล | แก้ย้อนหลังตามสิทธิ์ | ยกเลิกรายการผิดพลาด |
| การเข้าชั้นเรียน | ตารางสอน/บันทึกรายคาบ | รายวิชา/บุคคล | แก้บันทึกย้อนหลัง | ยกเลิกรายการผิดพลาด |
| ทดสอบการศึกษา | ข้อสอบ ชุดข้อสอบ แบบทดสอบ | ข้อสอบ ผลสอบ รายงาน | แก้แบบทดสอบ | ปิดใช้งานแบบทดสอบ |

## 16. ลำดับพัฒนาที่แนะนำ

1. Phase 1: แกนระบบ ผู้ใช้ สิทธิ์ บุคลากร นักเรียน ปีการศึกษา และไฟล์แนบ
2. Phase 2: งานบุคลากร ได้แก่ การลา ไปราชการ ปฏิบัติราชการ และจองห้องประชุม
3. Phase 3: งานเอกสาร ได้แก่ ไปรษณีย์ ตู้เอกสาร ข่าว และทะเบียนหนังสือราชการ
4. Phase 4: งานนักเรียน ได้แก่ มาเรียน เข้าชั้นเรียน สุขภาพ และออมทรัพย์
5. Phase 5: งานแผน งบประมาณ มาตรฐานการศึกษา และการเงิน
6. Phase 6: ผลสัมฤทธิ์และระบบทดสอบการศึกษา

ลำดับนี้ทำให้เริ่มจากตารางกลางก่อน แล้วค่อยพัฒนาโมดูลที่พึ่งพาข้อมูลกลาง ลดโอกาสแก้ฐานข้อมูลซ้ำระหว่างเขียนโปรแกรม
## 17. สถานะ implementation ล่าสุด: เมนูครู

อัปเดตระบบใช้งานจริงเพิ่มบทบาท `teacher` สำหรับครูและบุคลากร โดยเชื่อมจากหน้าแรกไปที่ `smsskrukeng/teacher/index.php` และหลัง login จะส่งต่อผู้ใช้บทบาทครูไปยังหน้าเมนูครูอัตโนมัติ

เมนูครูอ่านสิทธิ์จากตาราง `roles`, `permissions`, `modules`, `actions` ในฐานข้อมูลจริง และแสดงเฉพาะโมดูลที่ได้รับสิทธิ์ ได้แก่ `personnel_basic`, `planning`, `meeting_room`, `duty_attendance`, `leave`, `official_trip`, `document_cabinet`, `news_report`, `education_standard`, `student_basic`, `student_attendance`, `achievement`, `class_attendance`, และ `exam`

หน้ารายละเอียดเมนูครูอยู่ที่ `smsskrukeng/teacher/module.php?module={module_code}` ตรวจ permission ราย `module_code` ก่อนแสดงผล หากไม่มีสิทธิ์จะตอบ HTTP 403 และทุกครั้งที่เปิดเมนูที่มีสิทธิ์จะบันทึก `audit_logs` ด้วย action `view`

## 18. สถานะ implementation ล่าสุด: เมนูนักเรียน

อัปเดตระบบใช้งานจริงเพิ่มบทบาท `student` สำหรับนักเรียน โดยเชื่อมจากหน้าแรกไปที่ `smsskrukeng/student/index.php` และหลัง login จะส่งต่อผู้ใช้บทบาทนักเรียนไปยังหน้าเมนูนักเรียนอัตโนมัติ

เมนูนักเรียนอ่านสิทธิ์จากตาราง `roles`, `permissions`, `modules`, `actions` ในฐานข้อมูลจริง และแสดงเฉพาะโมดูลที่เกี่ยวกับนักเรียน ได้แก่ `student_basic`, `student_attendance`, `student_saving`, `student_health`, `achievement`, `class_attendance`, และ `exam`

หน้ารายละเอียดเมนูนักเรียนอยู่ที่ `smsskrukeng/student/module.php?module={module_code}` ตรวจ permission ราย `module_code` ก่อนแสดงผล หากไม่มีสิทธิ์จะตอบ HTTP 403 และทุกครั้งที่เปิดเมนูที่มีสิทธิ์จะบันทึก `audit_logs` ด้วย action `view`
## 19. สถานะการตรวจระบบล่าสุด

หน้า `admin/users.php` รองรับการเพิ่มและปิดเปิดผู้ใช้ครบทั้ง `admin`, `officer`, `teacher` และ `student` แล้ว โดยบัญชีบทบาท `student` สามารถระบุ `users.student_id` เพื่อเตรียมเชื่อมกับข้อมูลนักเรียนรายบุคคล

ฟอร์มที่เปลี่ยนข้อมูลสำคัญใช้ CSRF token แบบบังคับ หากไม่มี token หรือ token ไม่ถูกต้องจะตอบ HTTP 403 และไม่สร้างหรือแก้ไขข้อมูล

ข้อมูลบัญชีทดสอบ ค่าเชื่อมต่อฐานข้อมูล ชื่อตาราง และรายละเอียดเชิงเทคนิคต้องอยู่ในเอกสารคู่มือสำหรับผู้ดูแลเท่านั้น หน้าเว็บสำหรับผู้ใช้งานต้องไม่แสดงรหัสผ่านจริง ค่า connection หรือ reference table/id เพื่อความปลอดภัยและลดการเปิดเผยโครงสร้างภายในระบบ
