<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$date = $_GET['date'] ?? date('Y-m-d');
$date = date('Y-m-d', strtotime($date)); // validate

$records = $conn->query("
    SELECT a.*, s.full_name, s.student_code, s.image_student, s.class_name, s.gender
    FROM attendance a JOIN students s ON a.student_id=s.id
    WHERE a.attendance_date='$date'
    ORDER BY a.attendance_time ASC
");
$total   = $records ? $records->num_rows : 0;
$present = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE attendance_date='$date' AND status='Present'")->fetch_assoc()['c'];
$absent  = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE attendance_date='$date' AND status='Absent'")->fetch_assoc()['c'];
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/sider.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="ml-56 pt-14 p-6 fade-in">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Today Attendance</h2>
            <p class="text-gray-500 text-sm">Records for <?= date('d F Y', strtotime($date)) ?></p>
        </div>
        <div class="flex items-center gap-3">
            <form method="GET" class="flex items-center gap-2">
                <input type="date" name="date" value="<?= $date ?>"
                       class="px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white text-sm px-4 py-2 rounded-xl transition">
                    <i class="fas fa-calendar-check mr-1"></i>View
                </button>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4 card-shadow text-center">
            <p class="text-2xl font-bold text-gray-800"><?= $total ?></p>
            <p class="text-gray-500 text-xs mt-1">Total Records</p>
        </div>
        <div class="bg-green-50 rounded-xl p-4 card-shadow text-center border border-green-100">
            <p class="text-2xl font-bold text-green-600"><?= $present ?></p>
            <p class="text-green-500 text-xs mt-1">Present</p>
        </div>
        <div class="bg-red-50 rounded-xl p-4 card-shadow text-center border border-red-100">
            <p class="text-2xl font-bold text-red-500"><?= $absent ?></p>
            <p class="text-red-400 text-xs mt-1">Absent</p>
        </div>
    </div>

    <div class="bg-white rounded-xl card-shadow overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-700">Attendance Records</h3>
            <a href="/smart_attendance/attendance/export_excel.php?date=<?= $date ?>"
               class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Photo</th>
                        <th class="px-4 py-3 text-left">Student Code</th>
                        <th class="px-4 py-3 text-left">Full Name</th>
                        <th class="px-4 py-3 text-left">Class</th>
                        <th class="px-4 py-3 text-left">Time</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if ($records && $records->num_rows > 0):
                        $i = 1; $records->data_seek(0);
                        while ($row = $records->fetch_assoc()): ?>
                    <tr class="table-row">
                        <td class="px-4 py-3 text-gray-500"><?= $i++ ?></td>
                        <td class="px-4 py-3">
                            <?php if ($row['image_student']): ?>
                            <img src="/smart_attendance/asset/images/<?= htmlspecialchars($row['image_student']) ?>" class="w-8 h-8 rounded-full object-cover">
                            <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-blue-200 flex items-center justify-center text-blue-700 text-xs font-bold">
                                <?= strtoupper(substr($row['full_name'],0,1)) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 font-medium text-blue-700"><?= htmlspecialchars($row['student_code']) ?></td>
                        <td class="px-4 py-3 font-medium text-gray-800"><?= htmlspecialchars($row['full_name']) ?></td>
                        <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($row['class_name']) ?></td>
                        <td class="px-4 py-3 text-gray-600"><?= date('h:i:s A', strtotime($row['attendance_time'])) ?></td>
                        <td class="px-4 py-3">
                            <?php if ($row['status']==='Present'): ?>
                            <span class="bg-green-100 text-green-700 text-xs px-2.5 py-1 rounded-full font-medium">✓ Present</span>
                            <?php else: ?>
                            <span class="bg-red-100 text-red-600 text-xs px-2.5 py-1 rounded-full font-medium">✗ Absent</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="7" class="text-center py-12 text-gray-400">
                        <i class="fas fa-clipboard text-3xl mb-3 block opacity-30"></i>
                        No attendance records for this date.
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
