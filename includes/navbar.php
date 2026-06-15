<?php
$admin_name = $_SESSION['admin_name'] ?? 'Admin';
?>
<header class="fixed top-0 left-56 right-0 h-14 bg-white border-b border-gray-200 z-30 flex items-center justify-between px-6 shadow-sm">
    <div class="flex items-center gap-3">
        <button onclick="toggleSidebar()" class="text-gray-500 hover:text-primary">
            <i class="fas fa-bars text-lg"></i>
        </button>
        <h1 class="text-gray-700 font-semibold text-sm hidden md:block" id="page-title">Smart Attendance System</h1>
    </div>
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 bg-gray-100 rounded-full px-3 py-1.5">
            <div class="w-7 h-7 bg-secondary rounded-full flex items-center justify-center">
                <i class="fas fa-user text-white text-xs"></i>
            </div>
            <span class="text-sm font-medium text-gray-700"><?= htmlspecialchars($admin_name) ?></span>
        </div>
    </div>
</header>
<script>
function toggleSidebar() {
    const sidebar = document.querySelector('aside');
    sidebar.classList.toggle('-translate-x-full');
}
</script>
