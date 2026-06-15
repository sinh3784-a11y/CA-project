<?php
/**
 * API Endpoint for ESP32-CAM QR Scanner
 * URL: /smart_attendance/api/attendance.php
 * Method: GET or POST
 * Params: student_code (the scanned QR data)
 * 
 * ESP32-CAM Arduino code should send:
 * GET http://your-server/smart_attendance/api/attendance.php?student_code=ST001
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

require_once __DIR__ . '/../config/db.php';

// Get student_code from GET or POST
$student_code = trim($_GET['student_code'] ?? $_POST['student_code'] ?? '');

if (empty($student_code)) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'student_code is required'
    ]);
    exit;
}

// Find student
$stmt = $conn->prepare("SELECT * FROM students WHERE student_code = ?");
$stmt->bind_param('s', $student_code);
$stmt->execute();
$result  = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Student not found',
        'code'    => $student_code
    ]);
    exit;
}

$today = date('Y-m-d');
$time  = date('H:i:s');

// Check if already marked today
$check = $conn->prepare("SELECT * FROM attendance WHERE student_id=? AND attendance_date=?");
$check->bind_param('is', $student['id'], $today);
$check->execute();
$existing = $check->get_result()->fetch_assoc();

if ($existing) {
    echo json_encode([
        'status'       => 'already',
        'message'      => 'Attendance already recorded today',
        'student_code' => $student['student_code'],
        'name'         => $student['full_name'],
        'time'         => $existing['attendance_time'],
        'date'         => $today
    ]);
    exit;
}

// Save attendance
$ins = $conn->prepare("INSERT INTO attendance (student_id, attendance_date, attendance_time, status) VALUES (?,?,?,'Present')");
$ins->bind_param('iss', $student['id'], $today, $time);

if ($ins->execute()) {
    echo json_encode([
        'status'       => 'success',
        'message'      => 'Attendance saved',
        'student_code' => $student['student_code'],
        'name'         => $student['full_name'],
        'class'        => $student['class_name'],
        'time'         => $time,
        'date'         => $today
    ]);
} else {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Failed to save attendance'
    ]);
}
