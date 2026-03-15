<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json; charset=utf-8');
requireLogin();

$db = getDB();

// ── Summary counts ────────────────────────────────────────
$totals = $db->query(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'active')    AS active,
        SUM(status = 'graduated') AS graduated,
        SUM(status = 'inactive')  AS inactive,
        SUM(status = 'suspended') AS suspended
     FROM students"
)->fetch();

// ── New this month ────────────────────────────────────────
$newThisMonth = $db->query(
    "SELECT COUNT(*) AS cnt FROM students
     WHERE MONTH(created_at) = MONTH(NOW())
       AND YEAR(created_at)  = YEAR(NOW())"
)->fetchColumn();

// ── Students by faculty ───────────────────────────────────
$byFaculty = $db->query(
    "SELECT f.name_th AS name, COUNT(s.id) AS total
     FROM faculties f
     LEFT JOIN students s ON s.faculty_id = f.id
     GROUP BY f.id, f.name_th
     ORDER BY total DESC"
)->fetchAll();

// ── Students by year of study ─────────────────────────────
$byYear = $db->query(
    "SELECT year_of_study AS yr, COUNT(*) AS total
     FROM students
     WHERE status = 'active'
     GROUP BY year_of_study
     ORDER BY year_of_study"
)->fetchAll();

// ── Admissions by year (last 5 years) ────────────────────
$byAdmission = $db->query(
    "SELECT admission_year AS yr, COUNT(*) AS total
     FROM students
     WHERE admission_year IS NOT NULL
       AND admission_year >= YEAR(NOW()) - 4
     GROUP BY admission_year
     ORDER BY admission_year"
)->fetchAll();

// ── Gender distribution ───────────────────────────────────
$byGender = $db->query(
    "SELECT gender, COUNT(*) AS total FROM students GROUP BY gender"
)->fetchAll();

// ── Recent students (last 10) ─────────────────────────────
$recent = $db->query(
    "SELECT s.student_id, s.prefix, s.firstname, s.lastname,
            f.name_th AS faculty_name, d.name_th AS department_name,
            s.year_of_study, s.status, s.created_at
     FROM students s
     LEFT JOIN faculties f   ON s.faculty_id    = f.id
     LEFT JOIN departments d ON s.department_id = d.id
     ORDER BY s.created_at DESC LIMIT 10"
)->fetchAll();

jsonResponse(true, '', [
    'summary' => [
        'total'       => (int) $totals['total'],
        'active'      => (int) $totals['active'],
        'graduated'   => (int) $totals['graduated'],
        'inactive'    => (int) $totals['inactive'],
        'suspended'   => (int) $totals['suspended'],
        'new_month'   => (int) $newThisMonth,
    ],
    'by_faculty'   => $byFaculty,
    'by_year'      => $byYear,
    'by_admission' => $byAdmission,
    'by_gender'    => $byGender,
    'recent'       => $recent,
]);
