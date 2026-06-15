<?php
    session_start();
    session_destroy();
    header('Location: /smart_attendance/login.php');
    exit;
?>
