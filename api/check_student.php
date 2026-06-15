<?php
/**
 * Check if student exists by code
 * URL: /smart_attendance/api/check_student.php?code=ST001
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/db.php';

$code = trim($_GET['code'] ?? '');
if (!$code) {
    echo json_encode(['status'=>'error','message'=>'code required']);
    exit;
}

        $stmt = $conn->prepare("SELECT student_code, full_name, class_name, gender FROM students WHERE student_code=?");
        $stmt->bind_param('s', $code);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();

if ($student) {
    echo json_encode(['status'=>'found','student'=>$student]);
} else {
    echo json_encode(['status'=>'not_found','message'=>'Student not found']);
}
