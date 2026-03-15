<?php
// =====================================================
// Session Management
// =====================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
    ]);
}

function isLoggedIn(): bool {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Unauthorized', 'redirect' => '../login.php']);
            exit;
        }
        header('Location: ' . (strpos($_SERVER['PHP_SELF'], '/api/') !== false ? '../' : '') . 'login.php');
        exit;
    }
}

function getCurrentAdmin(): array {
    return [
        'id'       => $_SESSION['admin_id']       ?? null,
        'username' => $_SESSION['admin_username']  ?? '',
        'fullname' => $_SESSION['admin_fullname']  ?? '',
        'role'     => $_SESSION['admin_role']      ?? 'admin',
    ];
}

function setAdminSession(array $admin): void {
    session_regenerate_id(true);
    $_SESSION['admin_id']       = $admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['admin_fullname'] = $admin['fullname'];
    $_SESSION['admin_role']     = $admin['role'];
}

function destroySession(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function jsonResponse(bool $success, string $message = '', mixed $data = null, int $code = 200): never {
    header('Content-Type: application/json');
    http_response_code($code);
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) $response['data'] = $data;
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
