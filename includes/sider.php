<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir  = basename(dirname($_SERVER['PHP_SELF']));

function isActive($page, $dir = '') {
    global $current_page, $current_dir;
    if ($dir && $current_dir === $dir) return 'active';
    if (!$dir && $current_page === $page) return 'active';
    return '';
}
?>
<!-- Sidebar -->
<aside class="fixed left-0 top-0 h-full w-56 gradient-blue text-white z-40 flex flex-col">
    <!-- Logo -->
    <div class="p-4 border-b border-white/20">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-accent rounded-lg flex items-center justify-center">
                <i class="fas fa-graduation-cap text-white text-lg"></i>
            </div>
            <div>
                <p class="font-bold text-sm leading-tight">Smart</p>
                <p class="font-bold text-sm leading-tight text-accent">Attendance</p>
            </div>
        </div>
    </div>
    <!-- Nav Links -->
    <nav class="flex-1 py-4 px-3 space-y-1 overflow-y-auto">
        <a href="/smart_attendance/admin/dashboard.php"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium <?= isActive('dashboard.php','admin') ?>">
            <i class="fas fa-tachometer-alt w-4"></i> Dashboard
        </a>
        <a href="/smart_attendance/students/index.php"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium <?= isActive('index.php','students') ?>">
            <i class="fas fa-users w-4"></i> Students
        </a>
        <a href="/smart_attendance/students/generate_qr.php"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium <?= isActive('generate_qr.php','students') ?>">
            <i class="fas fa-qrcode w-4"></i> Generate QR
        </a>
        <a href="/smart_attendance/attendance/index.php"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium <?= isActive('index.php','attendance') ?>">
            <i class="fas fa-clipboard-check w-4"></i> Attendance
        </a>
        <a href="/smart_attendance/attendance/report.php"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium <?= isActive('report.php','attendance') ?>">
            <i class="fas fa-chart-bar w-4"></i> Report
        </a>
        <a href="/smart_attendance/admin/profile.php"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium <?= isActive('profile.php','admin') ?>">
            <i class="fas fa-user-circle w-4"></i> Profile
        </a>
        <a href="/smart_attendance/admin/settings.php"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium <?= isActive('settings.php','admin') ?>">
            <i class="fas fa-cog w-4"></i> Settings
        </a>
    </nav>
    <!-- Logout -->
    <div class="p-3 border-t border-white/20">
        <a href="/smart_attendance/logout.php"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-red-300 hover:text-white">
            <i class="fas fa-sign-out-alt w-4"></i> Logout
        </a>
    </div>
</aside>
