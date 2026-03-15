<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

match ($action) {
    'login'  => handleLogin(),
    'logout' => handleLogout(),
    default  => jsonResponse(false, 'Invalid action', code: 400),
};

function handleLogin(): void {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        jsonResponse(false, 'กรุณากรอก Username และ Password');
    }

    $db   = getDB();
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password'])) {
        jsonResponse(false, 'Username หรือ Password ไม่ถูกต้อง');
    }

    // Update last login
    $db->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")->execute([$admin['id']]);

    setAdminSession($admin);
    jsonResponse(true, 'เข้าสู่ระบบสำเร็จ', ['redirect' => 'dashboard.php']);
}

function handleLogout(): void {
    destroySession();
    jsonResponse(true, 'ออกจากระบบสำเร็จ');
}
