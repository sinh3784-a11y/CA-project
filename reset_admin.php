<?php
    $conn = new mysqli('localhost', 'root', '', 'smart_attendance');
    if ($conn->connect_error) die("Error: " . $conn->connect_error);

    // Delete all admins and create fresh one
    $conn->query("DELETE FROM admins");

    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    $conn->query("INSERT INTO admins (username, password, full_name, email) 
                VALUES ('admin', '$hash', 'Administrator', 'admin@gmail.com')");

    echo "<h2 style='color:green'>✓ Done! Admin reset successfully</h2>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b><br>";
    echo "Hash: " . $hash . "<br><br>";
    echo "Verify: " . (password_verify('admin123', $hash) ? '<b style=color:green>OK ✓</b>' : '<b style=color:red>FAIL</b>');
    echo "<br><br><a href='../login.php'>→ Go to Login</a>";
?>