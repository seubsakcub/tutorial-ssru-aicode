# คู่มือติดตั้งระบบ
## ระบบจัดการข้อมูลนักศึกษา มหาวิทยาลัยราชภัฎสวนสุนันทา

**เวอร์ชัน:** 1.0.0
**อัปเดตล่าสุด:** มีนาคม 2569

---

## สารบัญ

1. [ความต้องการของระบบ](#1-ความต้องการของระบบ)
2. [การติดตั้ง XAMPP](#2-การติดตั้ง-xampp)
3. [การติดตั้งโปรเจกต์](#3-การติดตั้งโปรเจกต์)
4. [การตั้งค่าฐานข้อมูล](#4-การตั้งค่าฐานข้อมูล)
5. [การตั้งค่าระบบ](#5-การตั้งค่าระบบ)
6. [การทดสอบระบบ](#6-การทดสอบระบบ)
7. [การแก้ไขปัญหาเบื้องต้น](#7-การแก้ไขปัญหาเบื้องต้น)

---

## 1. ความต้องการของระบบ

### ซอฟต์แวร์ที่จำเป็น

| ซอฟต์แวร์ | เวอร์ชันขั้นต่ำ | หมายเหตุ |
|---|---|---|
| XAMPP | 8.0+ | หรือ Apache + PHP + MySQL แยก |
| PHP | 8.0+ | ต้องเปิดใช้ extension: pdo, pdo_mysql, fileinfo |
| MySQL | 8.0+ | หรือ MariaDB 10.5+ |
| Apache | 2.4+ | รวมอยู่ใน XAMPP |
| เบราว์เซอร์ | Chrome 90+ / Firefox 88+ / Edge 90+ | รองรับ ES2020 |

### ทรัพยากรระบบ

| รายการ | ขั้นต่ำ |
|---|---|
| RAM | 512 MB |
| พื้นที่ดิสก์ | 100 MB (ไม่รวมรูปภาพนักศึกษา) |
| การเชื่อมต่ออินเทอร์เน็ต | ต้องการ (โหลด CDN) หรือใช้ออฟไลน์ได้หลังโหลดครั้งแรก |

---

## 2. การติดตั้ง XAMPP

### สำหรับ macOS

1. ดาวน์โหลด XAMPP จาก [https://www.apachefriends.org](https://www.apachefriends.org)
2. เปิดไฟล์ `.dmg` และลากไอคอน XAMPP ไปที่ Applications
3. เปิด XAMPP Control Panel จาก Applications

### สำหรับ Windows

1. ดาวน์โหลด XAMPP Installer จาก [https://www.apachefriends.org](https://www.apachefriends.org)
2. รันไฟล์ `xampp-windows-x64-x.x.x-installer.exe`
3. เลือก Components: **Apache, MySQL, PHP** (จำเป็น)
4. ติดตั้งที่ `C:\xampp\` (แนะนำ)

### เริ่มต้นใช้งาน XAMPP

1. เปิด **XAMPP Control Panel**
2. คลิก **Start** ที่ Apache
3. คลิก **Start** ที่ MySQL
4. ตรวจสอบว่าทั้งสองแสดงสีเขียว (Running)

```
✅ Apache   [Running] Port 80
✅ MySQL    [Running] Port 3306
```

> ⚠️ หาก Port 80 ถูกใช้งานอยู่ ให้เปลี่ยนเป็น Port 8080 ใน Apache Config

---

## 3. การติดตั้งโปรเจกต์

### ขั้นตอนที่ 1 — วางไฟล์โปรเจกต์

คัดลอกโฟลเดอร์ `ssru-1569-2` ไปวางใน htdocs:

**macOS:**
```
/Applications/XAMPP/xamppfiles/htdocs/ssru-1569-2/
```

**Windows:**
```
C:\xampp\htdocs\ssru-1569-2\
```

### ขั้นตอนที่ 2 — ตรวจสอบโครงสร้างไฟล์

ตรวจสอบว่ามีไฟล์และโฟลเดอร์ครบดังนี้:

```
ssru-1569-2/
├── ✅ index.php
├── ✅ login.php
├── ✅ logout.php
├── ✅ dashboard.php
├── ✅ students.php
├── ✅ install.php
├── ✅ config/
│   ├── database.php
│   └── session.php
├── ✅ api/
│   ├── auth.php
│   ├── students.php
│   ├── dashboard.php
│   └── faculties.php
├── ✅ assets/css/style.css
├── ✅ uploads/photos/        ← ต้องมีสิทธิ์เขียน
└── ✅ database/setup.sql
```

### ขั้นตอนที่ 3 — ตั้งค่าสิทธิ์โฟลเดอร์ uploads

โฟลเดอร์สำหรับเก็บรูปภาพต้องมีสิทธิ์เขียน:

**macOS / Linux:**
```bash
chmod 777 /Applications/XAMPP/xamppfiles/htdocs/ssru-1569-2/uploads/
chmod 777 /Applications/XAMPP/xamppfiles/htdocs/ssru-1569-2/uploads/photos/
```

**Windows:**
- คลิกขวาที่โฟลเดอร์ `uploads` → Properties
- แท็บ Security → Edit → เพิ่มสิทธิ์ Write ให้ `Everyone` หรือ `IIS_IUSRS`

---

## 4. การตั้งค่าฐานข้อมูล

### ขั้นตอนที่ 1 — ตั้งค่าการเชื่อมต่อ

เปิดไฟล์ `config/database.php` และแก้ไขค่าให้ตรงกับระบบ:

```php
define('DB_HOST', 'localhost');   // โฮสต์ MySQL
define('DB_USER', 'root');        // ชื่อผู้ใช้ MySQL
define('DB_PASS', '');            // รหัสผ่าน MySQL (XAMPP เริ่มต้นว่าง)
define('DB_NAME', 'ssru_students'); // ชื่อฐานข้อมูล
define('DB_PORT', 3306);          // พอร์ต MySQL
```

> 💡 **XAMPP เริ่มต้น:** username = `root`, password = ว่างเปล่า

### ขั้นตอนที่ 2 — รัน Install Script

เปิดเบราว์เซอร์แล้วไปที่:

```
http://localhost/ssru-1569-2/install.php
```

ระบบจะดำเนินการ:
- ✅ สร้างฐานข้อมูล `ssru_students`
- ✅ สร้างตาราง `admins`, `faculties`, `departments`, `students`
- ✅ นำเข้าข้อมูลคณะ 10 คณะ และสาขาวิชา 30+ สาขา
- ✅ สร้างบัญชี Admin เริ่มต้น

### หน้าต่างที่แสดงเมื่อสำเร็จ

```
✅ สร้างฐานข้อมูล ssru_students สำเร็จ
✅ สร้างตาราง admins, faculties, departments, students สำเร็จ
✅ นำเข้าข้อมูลคณะและสาขาวิชาสำเร็จ
✅ สร้างบัญชี admin เริ่มต้นสำเร็จ

👤 Username: admin
🔑 Password: admin1234
```

### ขั้นตอนที่ 3 — ตรวจสอบฐานข้อมูล (ไม่บังคับ)

เปิด phpMyAdmin ที่ `http://localhost/phpmyadmin` แล้วตรวจสอบว่ามีฐานข้อมูล `ssru_students` และตาราง 4 ตาราง:

| ตาราง | คำอธิบาย |
|---|---|
| `admins` | บัญชีผู้ดูแลระบบ |
| `faculties` | ข้อมูลคณะ |
| `departments` | ข้อมูลสาขาวิชา |
| `students` | ข้อมูลนักศึกษา |

---

## 5. การตั้งค่าระบบ

### ลบหรือเปลี่ยนชื่อ install.php

หลังติดตั้งสำเร็จ **ควรลบหรือเปลี่ยนชื่อ** ไฟล์ `install.php` เพื่อความปลอดภัย:

```bash
# macOS/Linux — เปลี่ยนชื่อ
mv /path/to/ssru-1569-2/install.php /path/to/ssru-1569-2/install.php.bak

# หรือลบทิ้ง
rm /path/to/ssru-1569-2/install.php
```

### ตั้งค่า PHP (แนะนำ)

เปิดไฟล์ `php.ini` (XAMPP: `/Applications/XAMPP/xamppfiles/etc/php.ini`) และตรวจสอบ:

```ini
; ขนาดไฟล์อัปโหลดสูงสุด
upload_max_filesize = 10M
post_max_size = 10M

; เวลา Session
session.gc_maxlifetime = 1440

; Timezone
date.timezone = Asia/Bangkok
```

หลังแก้ไข php.ini ให้ Restart Apache

---

## 6. การทดสอบระบบ

### Checklist หลังติดตั้ง

**ทดสอบตามลำดับ:**

- [ ] เปิด `http://localhost/ssru-1569-2/` → ต้อง redirect ไป login.php
- [ ] ล็อกอินด้วย admin / admin1234 → ต้องเข้า dashboard ได้
- [ ] Dashboard แสดง Chart และสถิติ → API ทำงานปกติ
- [ ] เพิ่มนักศึกษาใหม่ → บันทึกได้ไม่มี error
- [ ] อัปโหลดรูปภาพนักศึกษา → รูปแสดงใน list
- [ ] ค้นหานักศึกษา → ผลลัพธ์แสดงถูกต้อง
- [ ] แก้ไขข้อมูลนักศึกษา → บันทึกสำเร็จ
- [ ] ลบข้อมูลนักศึกษา → ลบสำเร็จ
- [ ] Export CSV → ไฟล์ดาวน์โหลดได้และเปิดอ่านได้

---

## 7. การแก้ไขปัญหาเบื้องต้น

### ❌ Error: "ไม่สามารถเชื่อมต่อฐานข้อมูลได้"

**สาเหตุ:** MySQL ไม่ได้รัน หรือ username/password ไม่ถูกต้อง

**แก้ไข:**
1. ตรวจสอบว่า MySQL Running ใน XAMPP Control Panel
2. เปิดไฟล์ `config/database.php` ตรวจสอบ `DB_USER` และ `DB_PASS`
3. ทดสอบเชื่อมต่อผ่าน phpMyAdmin ก่อน

---

### ❌ Error 500: "Internal Server Error"

**สาเหตุที่พบบ่อย:**
- PHP version ต่ำกว่า 8.0
- Column ในฐานข้อมูลไม่ตรงกับโค้ด

**ตรวจสอบ PHP Error Log:**
- macOS: `/Applications/XAMPP/xamppfiles/logs/php_error_log`
- Windows: `C:\xampp\php\logs\php_error_log`

---

### ❌ อัปโหลดรูปภาพไม่ได้: "Permission Denied"

**แก้ไข macOS/Linux:**
```bash
chmod 777 /Applications/XAMPP/xamppfiles/htdocs/ssru-1569-2/uploads/
chmod 777 /Applications/XAMPP/xamppfiles/htdocs/ssru-1569-2/uploads/photos/
```

**แก้ไข Windows:**
- คลิกขวาโฟลเดอร์ `uploads` → Properties → Security → Edit → Full Control

---

### ❌ หน้าเว็บแสดงผิดปกติ / CSS ไม่โหลด

**สาเหตุ:** ไฟล์ CSS หรือ CDN โหลดไม่ได้

**แก้ไข:**
1. ตรวจสอบ `assets/css/style.css` มีอยู่
2. ตรวจสอบการเชื่อมต่ออินเทอร์เน็ต (Bootstrap, FontAwesome โหลดจาก CDN)
3. กด `Ctrl + Shift + R` (Hard Refresh) ในเบราว์เซอร์

---

### ❌ Login ไม่ได้: "Username หรือ Password ไม่ถูกต้อง"

**รีเซ็ตรหัสผ่าน Admin ผ่าน phpMyAdmin:**

```sql
UPDATE admins
SET password = '$2y$10$lyXuVPk3qX1Y4KtrYT3a0e33q4/.SKSpuy6qxT/en.VVVBnv9z7qS'
WHERE username = 'admin';
-- รหัสผ่านใหม่: admin1234
```

---

### ❌ ตาราง students ไม่มี column บางตัว

หากมี Error เกี่ยวกับ column ไม่พบ ให้รัน SQL นี้ใน phpMyAdmin:

```sql
USE ssru_students;

-- ตรวจสอบ column ปัจจุบัน
DESCRIBE students;

-- แก้ไข column ที่อาจผิด
ALTER TABLE students
  MODIFY COLUMN admission_year SMALLINT(6) DEFAULT NULL;
```

---

## ข้อมูลติดต่อ

หากพบปัญหาในการติดตั้งหรือใช้งาน กรุณาติดต่อผู้ดูแลระบบ

---

*มหาวิทยาลัยราชภัฎสวนสุนันทา | Suan Sunandha Rajabhat University*
