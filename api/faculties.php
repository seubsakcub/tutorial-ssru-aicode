<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json; charset=utf-8');
requireLogin();

$action = $_GET['action'] ?? 'list';

match ($action) {
    'list'        => getFaculties(),
    'departments' => getDepartments(),
    default       => jsonResponse(false, 'Invalid action', code: 400),
};

function getFaculties(): void {
    $db   = getDB();
    $rows = $db->query("SELECT id, code, name_th, name_en FROM faculties ORDER BY name_th")->fetchAll();
    jsonResponse(true, '', $rows);
}

function getDepartments(): void {
    $faculty_id = (int) ($_GET['faculty_id'] ?? 0);
    $db   = getDB();
    $stmt = $db->prepare(
        "SELECT id, code, name_th, name_en FROM departments WHERE faculty_id = ? ORDER BY name_th"
    );
    $stmt->execute([$faculty_id]);
    jsonResponse(true, '', $stmt->fetchAll());
}
