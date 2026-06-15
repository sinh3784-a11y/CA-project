<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: /smart_attendance/admin/dashboard.php');
    exit;
}
require_once __DIR__ . '/config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            header('Location: /smart_attendance/admin/dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password!';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Smart Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script>tailwind.config={theme:{extend:{fontFamily:{poppins:['Poppins','sans-serif']}}}}</script>
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 50%, #e0f2fe 100%); }
        .login-card { box-shadow: 0 20px 60px rgba(30,58,95,0.15); }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
        .float-icon { animation: float 3s ease-in-out infinite; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        .fade-up { animation: fadeUp 0.5s ease forwards; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <!-- Decorative circles -->
    <div class="fixed top-0 left-0 w-72 h-72 bg-blue-200/30 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
    <div class="fixed bottom-0 right-0 w-96 h-96 bg-cyan-200/30 rounded-full translate-x-1/2 translate-y-1/2 blur-3xl"></div>

    <div class="w-full max-w-md fade-up">
        <!-- Header Badge -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur rounded-full px-4 py-2 shadow text-sm font-medium text-blue-700">
                <i class="fas fa-qrcode"></i> ESP32-CAM + PHP + MySQL
            </div>
        </div>

        <div class="bg-white rounded-2xl login-card p-8">
            <!-- Logo -->
            <div class="text-center mb-6">
                <div class="float-icon inline-block">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-900 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                        <i class="fas fa-graduation-cap text-white text-3xl"></i>
                    </div>
                </div>
                <h2 class="text-2xl font-bold text-blue-900 mt-4">Smart Attendance</h2>
                <p class="text-gray-400 text-sm mt-1">Please login to your account</p>
            </div>

            <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-4 py-3 mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-user text-sm"></i>
                        </span>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                               placeholder="Enter username"
                               class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"/>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-lock text-sm"></i>
                        </span>
                        <input type="password" name="password" placeholder="Enter password" id="pwd"
                               class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"/>
                        <button type="button" onclick="togglePwd()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye text-sm" id="eye-icon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-700 to-blue-900 hover:from-blue-800 hover:to-blue-950 text-white font-semibold py-3 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl active:scale-95">
                    <i class="fas fa-sign-in-alt mr-2"></i> Login
                </button>
            </form>

            <p class="text-center text-xs text-gray-400 mt-5">Default: admin / admin123</p>
        </div>
    </div>

    <script>
    function togglePwd() {
        const pwd = document.getElementById('pwd');
        const icon = document.getElementById('eye-icon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.className = 'fas fa-eye-slash text-sm';
        } else {
            pwd.type = 'password';
            icon.className = 'fas fa-eye text-sm';
        }
    }
    </script>
</body>
</html>
