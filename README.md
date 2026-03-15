# 🎓 SSRU Student Management System

ระบบจัดการข้อมูลนักศึกษา มหาวิทยาลัยราชภัฎสวนสุนันทา
**Suan Sunandha Rajabhat University — Student Management System**

---

## 📋 ภาพรวมระบบ

ระบบบริหารจัดการข้อมูลนักศึกษาสำหรับเจ้าหน้าที่ มหาวิทยาลัยราชภัฎสวนสุนันทา รองรับการเพิ่ม แก้ไข ลบ ค้นหา และแสดงผลข้อมูลนักศึกษาผ่านหน้าเว็บ พร้อม Dashboard สรุปสถิติแบบ Real-time

## ✨ ฟีเจอร์หลัก

| ฟีเจอร์ | รายละเอียด |
|---|---|
| 🔐 Admin Login | ระบบล็อกอินด้วย Session + bcrypt |
| 📊 Dashboard | สถิติรวม Charts และรายการล่าสุด |
| 👤 เพิ่มนักศึกษา | ฟอร์มครบถ้วน 20+ fields พร้อมอัปโหลดรูป |
| ✏️ แก้ไขข้อมูล | แก้ไขข้อมูลผ่าน Modal พร้อม AJAX |
| 🗑️ ลบข้อมูล | ยืนยันก่อนลบด้วย SweetAlert2 |
| 🔍 ค้นหา / Filter | ค้นหา real-time ตาม ชื่อ/รหัส/คณะ/สถานะ/ชั้นปี |
| 📥 Export CSV | Export ข้อมูลตาม filter ปัจจุบัน |
| 🖼️ อัปโหลดรูป | รองรับ JPG, PNG, WebP ไม่เกิน 2MB |

## 🛠️ Tech Stack

```
Frontend  : HTML5, Bootstrap 5.3, jQuery 3.7, DataTables, Chart.js, SweetAlert2
Backend   : PHP 8.0+
Database  : MySQL 8 / MariaDB
Server    : Apache (XAMPP)
```

## 📁 โครงสร้างโปรเจกต์

```
ssru-1569-2/
├── index.php               # Entry point (redirect)
├── login.php               # หน้าเข้าสู่ระบบ
├── logout.php              # ออกจากระบบ
├── dashboard.php           # Dashboard หลัก
├── students.php            # จัดการนักศึกษา
├── install.php             # ติดตั้งฐานข้อมูล (รันครั้งเดียว)
├── config/
│   ├── database.php        # Database connection (PDO)
│   └── session.php         # Session management
├── api/
│   ├── auth.php            # Login/Logout API
│   ├── students.php        # Students CRUD API
│   ├── dashboard.php       # Dashboard stats API
│   └── faculties.php       # Faculties/Departments API
├── assets/
│   └── css/style.css       # Custom styles
├── uploads/
│   └── photos/             # Student photo uploads
├── database/
│   └── setup.sql           # SQL schema + seed data
└── docs/
    ├── installation.md     # คู่มือติดตั้ง
    └── user-manual.md      # คู่มือการใช้งาน
```

## 🚀 ติดตั้งอย่างรวดเร็ว

```bash
# 1. วางโฟลเดอร์โปรเจกต์ใน htdocs
/Applications/XAMPP/xamppfiles/htdocs/ssru-1569-2/

# 2. เปิด XAMPP แล้วสตาร์ท Apache และ MySQL

# 3. เปิดเบราว์เซอร์แล้วไปที่
http://localhost/ssru-1569-2/install.php

# 4. เข้าสู่ระบบด้วย
Username : admin
Password : admin1234
```

> 📖 ดูคู่มือติดตั้งฉบับเต็มได้ที่ [`docs/installation.md`](docs/installation.md)

## 🔑 ข้อมูล Login เริ่มต้น

| Field | ค่า |
|---|---|
| Username | `admin` |
| Password | `admin1234` |

> ⚠️ **กรุณาเปลี่ยนรหัสผ่านหลังเข้าสู่ระบบครั้งแรก**

## 📸 หน้าจอระบบ

| หน้า | URL |
|---|---|
| Login | `/login.php` |
| Dashboard | `/dashboard.php` |
| นักศึกษา | `/students.php` |

## 📄 เอกสาร

- [คู่มือติดตั้งระบบ](docs/installation.md)
- [คู่มือการใช้งาน](docs/user-manual.md)

## 👥 ข้อมูลในระบบ (Seed Data)

- 🏛️ คณะ : 10 คณะ/วิทยาลัย
- 📚 สาขาวิชา : 30+ สาขา
- 👤 Admin : 1 บัญชี (superadmin)

---

*พัฒนาสำหรับ มหาวิทยาลัยราชภัฎสวนสุนันทา | Suan Sunandha Rajabhat University*
