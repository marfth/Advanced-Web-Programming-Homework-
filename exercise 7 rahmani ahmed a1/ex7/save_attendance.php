<?php
// Exercise 7: saves the presence/participation of one student (called by AJAX).
header('Content-Type: application/json; charset=utf-8');
session_start();

// Only a logged-in professor may save (adapt to what check_login.php stores)
if (($_SESSION['role'] ?? '') !== 'professor') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'forbidden']);
    exit;
}

$sessionId    = (int)($_POST['session_id'] ?? 0);
$studentId    = $_POST['student_id'] ?? '';
$present      = (int)($_POST['present'] ?? 0) === 1 ? 1 : 0;
$participated = ($present && (int)($_POST['participated'] ?? 0) === 1) ? 1 : 0;

if ($sessionId <= 0 || !ctype_digit((string)$studentId)) {
    echo json_encode(['success' => false, 'error' => 'bad_request']);
    exit;
}

// Adapt the connection settings and table names to YOUR database
$pdo = new PDO('mysql:host=localhost;dbname=attendance_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$stmt = $pdo->prepare(
    'INSERT INTO attendance (session_id, student_id, present, participated)
     VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE present = VALUES(present), participated = VALUES(participated)'
);
$stmt->execute([$sessionId, (int)$studentId, $present, $participated]);

echo json_encode(['success' => true]);
