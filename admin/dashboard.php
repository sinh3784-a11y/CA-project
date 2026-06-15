<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Stats
$total_students = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$today = date('Y-m-d');
$present_today = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE attendance_date='$today' AND status='Present'")->fetch_assoc()['c'];
$absent_today  = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE attendance_date='$today' AND status='Absent'")->fetch_assoc()['c'];
$total_records = $conn->query("SELECT COUNT(*) as c FROM attendance")->fetch_assoc()['c'];

// Weekly attendance data (last 7 days)
$weekly = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $label = date('D', strtotime("-$i days"));
    $cnt = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE attendance_date='$d' AND status='Present'")->fetch_assoc()['c'];
    $weekly[] = ['label' => $label, 'count' => (int)$cnt, 'date' => $d];
}

// Recent attendance
$recent = $conn->query("
    SELECT a.*, s.full_name, s.student_code, s.image_student, s.class_name
    FROM attendance a JOIN students s ON a.student_id=s.id
    WHERE a.attendance_date='$today'
    ORDER BY a.attendance_time DESC LIMIT 5
");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/sider.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="ml-56 pt-14 p-6 fade-in">
    <!-- Page Title -->
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-gray-500 text-sm"><?= date('l, d F Y') ?></p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 card-shadow flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Total Students</p>
                <p class="text-2xl font-bold text-gray-800"><?= $total_students ?></p>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 card-shadow flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Present Today</p>
                <p class="text-2xl font-bold text-green-600"><?= $present_today ?></p>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 card-shadow flex items-center gap-4">
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-user-times text-red-500 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Absent Today</p>
                <p class="text-2xl font-bold text-red-500"><?= $absent_today ?></p>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 card-shadow flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-database text-purple-500 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Total Records</p>
                <p class="text-2xl font-bold text-gray-800"><?= number_format($total_records) ?></p>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        <!-- Weekly Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl p-5 card-shadow">
            <h3 class="font-semibold text-gray-700 mb-4">Attendance This Week</h3>
            <div class="relative h-48">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
        <!-- Donut Chart -->
        <div class="bg-white rounded-xl p-5 card-shadow flex flex-col items-center justify-center">
            <h3 class="font-semibold text-gray-700 mb-4 self-start">Attendance Ratio</h3>
            <div class="relative">
                <canvas id="donutChart" width="160" height="160"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <?php
                    $total_today = $present_today + $absent_today;
                    $ratio = $total_today > 0 ? round($present_today/$total_today*100) : 0;
                    ?>
                    <span class="text-2xl font-bold text-gray-800"><?= $ratio ?>%</span>
                    <span class="text-xs text-gray-500">Present</span>
                </div>
            </div>
            <div class="flex gap-4 mt-3">
                <div class="flex items-center gap-1.5 text-xs text-gray-600">
                    <span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span> Present
                </div>
                <div class="flex items-center gap-1.5 text-xs text-gray-600">
                    <span class="w-3 h-3 rounded-full bg-red-400 inline-block"></span> Absent
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance Today -->
    <div class="bg-white rounded-xl card-shadow overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <h3 class="font-semibold text-gray-700">Today's Attendance</h3>
            <a href="/smart_attendance/attendance/today.php" class="text-blue-600 text-sm hover:underline">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Student</th>
                        <th class="px-4 py-3 text-left">Code</th>
                        <th class="px-4 py-3 text-left">Class</th>
                        <th class="px-4 py-3 text-left">Time</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if ($recent && $recent->num_rows > 0):
                        $i = 1;
                        while ($row = $recent->fetch_assoc()): ?>
                    <tr class="table-row">
                        <td class="px-4 py-3 text-gray-500"><?= $i++ ?></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <?php if ($row['image_student']): ?>
                                <img src="/smart_attendance/asset/images/<?= htmlspecialchars($row['image_student']) ?>" class="w-7 h-7 rounded-full object-cover">
                                <?php else: ?>
                                <div class="w-7 h-7 rounded-full bg-blue-200 flex items-center justify-center text-blue-700 text-xs font-bold">
                                    <?= strtoupper(substr($row['full_name'],0,1)) ?>
                                </div>
                                <?php endif; ?>
                                <span class="font-medium text-gray-800"><?= htmlspecialchars($row['full_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($row['student_code']) ?></td>
                        <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($row['class_name']) ?></td>
                        <td class="px-4 py-3 text-gray-600"><?= date('h:i:s A', strtotime($row['attendance_time'])) ?></td>
                        <td class="px-4 py-3">
                            <?php if ($row['status'] === 'Present'): ?>
                            <span class="bg-green-100 text-green-700 text-xs px-2.5 py-1 rounded-full font-medium">Present</span>
                            <?php else: ?>
                            <span class="bg-red-100 text-red-600 text-xs px-2.5 py-1 rounded-full font-medium">Absent</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="6" class="text-center py-8 text-gray-400">No attendance records for today.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Weekly Line Chart
const weeklyLabels = <?= json_encode(array_column($weekly, 'label')) ?>;
const weeklyCounts = <?= json_encode(array_column($weekly, 'count')) ?>;

new Chart(document.getElementById('weeklyChart'), {
    type: 'line',
    data: {
        labels: weeklyLabels,
        datasets: [{
            label: 'Present',
            data: weeklyCounts,
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,0.08)',
            borderWidth: 2.5,
            pointBackgroundColor: '#2563eb',
            pointRadius: 4,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});

// Donut Chart
const p = <?= $present_today ?>, a = <?= $absent_today ?>;
new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        datasets: [{
            data: [p || 1, a],
            backgroundColor: ['#10b981', '#f87171'],
            borderWidth: 0,
            cutout: '72%'
        }]
    },
    options: { plugins: { legend: { display: false } }, animation: { duration: 1000 } }
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
