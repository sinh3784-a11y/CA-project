<?php
// Simple test response page
header('Content-Type: application/json');
echo json_encode([
    'status'  => 'ok',
    'message' => 'Smart Attendance API is running',
    'version' => '1.0',
    'time'    => date('Y-m-d H:i:s')
]);
