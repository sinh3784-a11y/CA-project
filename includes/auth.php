<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /smart_attendance/login.php');
    exit;
}
?>
