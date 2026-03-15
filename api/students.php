<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json; charset=utf-8');
requireLogin();

$action = $_REQUEST['action'] ?? '';

match ($action) {
    'list'   => handleList(),
    'get'    => handleGet(),
    'add'    => handleAdd(),
    'edit'   => handleEdit(),
    'delete' => handleDelete(),
    default  => jsonResponse(false, 'Invalid action', code: 400),
};

// ─── List / Search ───────────────────────────────────────
function handleList(): void {
    $db     = getDB();
    $search = trim($_GET['search'] ?? '');
    $fid    = (int) ($_GET['faculty_id'] ?? 0);
    $status = $_GET['status'] ?? '';
    $year   = (int) ($_GET['year_of_study'] ?? 0);

    $sql = "SELECT s.id, s.student_id, s.prefix, s.firstname, s.lastname,
                   s.firstname_en, s.lastname_en,
                   f.name_th AS faculty_name, d.name_th AS department_name,
                   s.year_of_study, s.admission_year, s.gender,
                   s.email, s.phone, s.gpa, s.status, s.photo, s.created_at
            FROM students s
            LEFT JOIN faculties f    ON s.faculty_id    = f.id
            LEFT JOIN departments d  ON s.department_id = d.id
            WHERE 1=1";
    $params = [];

    if ($search) {
        $like = "%$search%";
        $sql .= " AND (s.student_id LIKE ? OR s.firstname LIKE ? OR s.lastname LIKE ?
                    OR s.firstname_en LIKE ? OR s.lastname_en LIKE ? OR s.email LIKE ?)";
        array_push($params, $like, $like, $like, $like, $like, $like);
    }
    if ($fid)    { $sql .= " AND s.faculty_id = ?";    $params[] = $fid; }
    if ($status) { $sql .= " AND s.status = ?";        $params[] = $status; }
    if ($year)   { $sql .= " AND s.year_of_study = ?"; $params[] = $year; }

    $sql .= " ORDER BY s.created_at DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // Count total
    $count = count($rows);
    jsonResponse(true, '', ['students' => $rows, 'total' => $count]);
}

// ─── Get single student ───────────────────────────────────
function handleGet(): void {
    $id  = (int) ($_GET['id'] ?? 0);
    $db  = getDB();
    $stmt = $db->prepare(
        "SELECT s.*, f.name_th AS faculty_name, d.name_th AS department_name
         FROM students s
         LEFT JOIN faculties f   ON s.faculty_id    = f.id
         LEFT JOIN departments d ON s.department_id = d.id
         WHERE s.id = ? LIMIT 1"
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if (!$row) jsonResponse(false, 'ไม่พบข้อมูลนักศึกษา', code: 404);
    jsonResponse(true, '', $row);
}

// ─── Add student ──────────────────────────────────────────
function handleAdd(): void {
    $data   = collectPostData();
    $errors = validateData($data);
    if ($errors) jsonResponse(false, implode(' | ', $errors));

    $db = getDB();

    // Check duplicate student_id
    $check = $db->prepare("SELECT id FROM students WHERE student_id = ?");
    $check->execute([$data['student_id']]);
    if ($check->fetch()) {
        jsonResponse(false, "รหัสนักศึกษา {$data['student_id']} มีอยู่ในระบบแล้ว");
    }

    $photo = handlePhotoUpload();

    $sql = "INSERT INTO students
            (student_id, prefix, firstname, lastname, firstname_en, lastname_en,
             faculty_id, department_id, year_of_study, admission_year,
             gender, birthdate, national_id, email, phone, address, gpa, status, photo, note)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $db->prepare($sql);
    $stmt->execute([
        $data['student_id'], $data['prefix'],
        $data['firstname'],  $data['lastname'],
        $data['firstname_en'] ?: null, $data['lastname_en'] ?: null,
        $data['faculty_id'] ?: null, $data['department_id'] ?: null,
        $data['year_of_study'], $data['admission_year'] ?: null,
        $data['gender'], $data['birthdate'] ?: null,
        $data['national_id'] ?: null, $data['email'] ?: null,
        $data['phone'] ?: null, $data['address'] ?: null,
        $data['gpa'], $data['status'],
        $photo, $data['note'] ?: null,
    ]);

    jsonResponse(true, 'เพิ่มข้อมูลนักศึกษาสำเร็จ', ['id' => $db->lastInsertId()]);
}

// ─── Edit student ─────────────────────────────────────────
function handleEdit(): void {
    $id   = (int) ($_POST['id'] ?? 0);
    if (!$id) jsonResponse(false, 'ไม่พบ ID นักศึกษา');

    $data   = collectPostData();
    $errors = validateData($data, $id);
    if ($errors) jsonResponse(false, implode(' | ', $errors));

    $db = getDB();

    // Check exists
    $check = $db->prepare("SELECT id, photo FROM students WHERE id = ?");
    $check->execute([$id]);
    $existing = $check->fetch();
    if (!$existing) jsonResponse(false, 'ไม่พบข้อมูลนักศึกษา');

    // Check duplicate student_id (exclude self)
    $dup = $db->prepare("SELECT id FROM students WHERE student_id = ? AND id != ?");
    $dup->execute([$data['student_id'], $id]);
    if ($dup->fetch()) {
        jsonResponse(false, "รหัสนักศึกษา {$data['student_id']} มีอยู่ในระบบแล้ว");
    }

    $photo = handlePhotoUpload($existing['photo']);

    $sql = "UPDATE students SET
            student_id=?, prefix=?, firstname=?, lastname=?,
            firstname_en=?, lastname_en=?, faculty_id=?, department_id=?,
            year_of_study=?, admission_year=?, gender=?, birthdate=?,
            national_id=?, email=?, phone=?, address=?, gpa=?, status=?, photo=?, note=?
            WHERE id=?";

    $stmt = $db->prepare($sql);
    $stmt->execute([
        $data['student_id'], $data['prefix'],
        $data['firstname'],  $data['lastname'],
        $data['firstname_en'] ?: null, $data['lastname_en'] ?: null,
        $data['faculty_id'] ?: null, $data['department_id'] ?: null,
        $data['year_of_study'], $data['admission_year'] ?: null,
        $data['gender'], $data['birthdate'] ?: null,
        $data['national_id'] ?: null, $data['email'] ?: null,
        $data['phone'] ?: null, $data['address'] ?: null,
        $data['gpa'], $data['status'],
        $photo, $data['note'] ?: null,
        $id,
    ]);

    jsonResponse(true, 'แก้ไขข้อมูลนักศึกษาสำเร็จ');
}

// ─── Delete student ───────────────────────────────────────
function handleDelete(): void {
    $id = (int) ($_POST['id'] ?? 0);
    if (!$id) jsonResponse(false, 'ไม่พบ ID นักศึกษา');

    $db  = getDB();
    $chk = $db->prepare("SELECT id, photo FROM students WHERE id = ?");
    $chk->execute([$id]);
    $row = $chk->fetch();
    if (!$row) jsonResponse(false, 'ไม่พบข้อมูลนักศึกษา');

    // Delete photo file if exists
    if ($row['photo']) {
        $path = dirname(__DIR__) . '/uploads/photos/' . $row['photo'];
        if (file_exists($path)) unlink($path);
    }

    $db->prepare("DELETE FROM students WHERE id = ?")->execute([$id]);
    jsonResponse(true, 'ลบข้อมูลนักศึกษาสำเร็จ');
}

// ─── Helpers ──────────────────────────────────────────────
function collectPostData(): array {
    return [
        'student_id'     => trim($_POST['student_id']    ?? ''),
        'prefix'         => $_POST['prefix']             ?? 'นาย',
        'firstname'      => trim($_POST['firstname']     ?? ''),
        'lastname'       => trim($_POST['lastname']      ?? ''),
        'firstname_en'   => trim($_POST['firstname_en']  ?? ''),
        'lastname_en'    => trim($_POST['lastname_en']   ?? ''),
        'faculty_id'     => $_POST['faculty_id']         ?? '',
        'department_id'  => $_POST['department_id']      ?? '',
        'year_of_study'  => (int) ($_POST['year_of_study'] ?? 1),
        'admission_year' => $_POST['admission_year']     ?? '',
        'gender'         => $_POST['gender']             ?? 'male',
        'birthdate'      => $_POST['birthdate']          ?? '',
        'national_id'    => trim($_POST['national_id']   ?? ''),
        'email'          => trim($_POST['email']         ?? ''),
        'phone'          => trim($_POST['phone']         ?? ''),
        'address'        => trim($_POST['address']       ?? ''),
        'gpa'            => (float) ($_POST['gpa']       ?? 0),
        'status'         => $_POST['status']             ?? 'active',
        'note'           => trim($_POST['note']          ?? ''),
    ];
}

function validateData(array $d, int $excludeId = 0): array {
    $errors = [];
    if (!$d['student_id']) $errors[] = 'กรุณากรอกรหัสนักศึกษา';
    if (!$d['firstname'])  $errors[] = 'กรุณากรอกชื่อ';
    if (!$d['lastname'])   $errors[] = 'กรุณากรอกนามสกุล';
    if ($d['gpa'] < 0 || $d['gpa'] > 4.0) $errors[] = 'เกรดเฉลี่ยต้องอยู่ระหว่าง 0.00 - 4.00';
    if ($d['email'] && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
    return $errors;
}

function handlePhotoUpload(?string $oldPhoto = null): ?string {
    if (empty($_FILES['photo']['name'])) return $oldPhoto;

    $file    = $_FILES['photo'];
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    $finfo   = finfo_open(FILEINFO_MIME_TYPE);
    $mime    = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowed)) {
        jsonResponse(false, 'ไฟล์รูปต้องเป็น JPG, PNG หรือ WebP เท่านั้น');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        jsonResponse(false, 'ขนาดไฟล์รูปต้องไม่เกิน 2MB');
    }

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('photo_', true) . '.' . $ext;
    $dest     = dirname(__DIR__) . '/uploads/photos/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        jsonResponse(false, 'อัปโหลดรูปภาพไม่สำเร็จ');
    }

    // Delete old photo
    if ($oldPhoto) {
        $oldPath = dirname(__DIR__) . '/uploads/photos/' . $oldPhoto;
        if (file_exists($oldPath)) unlink($oldPath);
    }

    return $filename;
}
