<?php
// =====================================================
// Installation Script - รันครั้งเดียวเพื่อสร้างฐานข้อมูล
// =====================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', 3306);

$steps  = [];
$errors = [];

try {
    // Connect without DB name
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%d;charset=utf8mb4', DB_HOST, DB_PORT),
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Run SQL file
    $sql = file_get_contents(__DIR__ . '/database/setup.sql');

    // Split by delimiter and execute
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
        if ($stmt !== '') {
            $pdo->exec($stmt);
        }
    }
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    $steps[] = '✅ สร้างฐานข้อมูล <code>ssru_students</code> สำเร็จ';
    $steps[] = '✅ สร้างตาราง admins, faculties, departments, students สำเร็จ';
    $steps[] = '✅ นำเข้าข้อมูลคณะและสาขาวิชาสำเร็จ';
    $steps[] = '✅ สร้างบัญชี admin เริ่มต้นสำเร็จ';

} catch (PDOException $e) {
    $errors[] = 'Error: ' . $e->getMessage();
}

$success = empty($errors);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ติดตั้งระบบ - SSRU</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
body { background: #f0f2f5; min-height: 100vh; display:flex; align-items:center; justify-content:center; }
.install-card { max-width: 560px; width:100%; border-radius: 16px; overflow:hidden; box-shadow: 0 8px 32px rgba(0,0,0,.12); }
.install-header { background: #1B3A6B; color:#fff; padding: 2rem; text-align:center; }
</style>
</head>
<body>
<div class="install-card bg-white">
  <div class="install-header">
    <h4 class="mb-1">🎓 ติดตั้งระบบ SSRU</h4>
    <p class="mb-0 opacity-75 small">ระบบจัดการข้อมูลนักศึกษา มหาวิทยาลัยราชภัฎสวนสุนันทา</p>
  </div>
  <div class="p-4">
    <?php if ($success): ?>
      <div class="alert alert-success">
        <h6 class="fw-bold mb-2">✅ ติดตั้งสำเร็จ!</h6>
        <?php foreach ($steps as $s): ?>
          <p class="mb-1 small"><?= $s ?></p>
        <?php endforeach; ?>
      </div>
      <div class="card border-0 bg-light rounded-3 p-3 mb-4">
        <p class="mb-1 fw-bold">ข้อมูลเข้าสู่ระบบเริ่มต้น:</p>
        <p class="mb-0">👤 Username: <code>admin</code></p>
        <p class="mb-0">🔑 Password: <code>admin1234</code></p>
        <p class="mt-2 mb-0 text-danger small">⚠️ กรุณาเปลี่ยนรหัสผ่านหลังเข้าสู่ระบบ</p>
      </div>
      <div class="alert alert-warning small">
        ⚠️ <strong>ความปลอดภัย:</strong> กรุณาลบหรือเปลี่ยนชื่อไฟล์ <code>install.php</code> หลังติดตั้งเสร็จ
      </div>
      <a href="login.php" class="btn btn-primary w-100">เข้าสู่ระบบ →</a>
    <?php else: ?>
      <div class="alert alert-danger">
        <h6 class="fw-bold">❌ เกิดข้อผิดพลาด</h6>
        <?php foreach ($errors as $e): ?>
          <p class="mb-1 small"><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
      </div>
      <div class="card border-0 bg-light rounded-3 p-3 mb-3">
        <p class="mb-1 fw-bold small">กรุณาตรวจสอบ:</p>
        <ul class="mb-0 small">
          <li>MySQL Server ทำงานอยู่</li>
          <li>ตั้งค่า DB_USER / DB_PASS ใน <code>config/database.php</code></li>
          <li>ผู้ใช้มีสิทธิ์สร้างฐานข้อมูล</li>
        </ul>
      </div>
      <button onclick="location.reload()" class="btn btn-warning w-100">ลองใหม่อีกครั้ง</button>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
