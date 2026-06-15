<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$from   = $_GET['from']   ?? date('Y-m-01');
$to     = $_GET['to']     ?? date('Y-m-d');
$search = trim($_GET['search'] ?? '');

$from = date('Y-m-d', strtotime($from));
$to   = date('Y-m-d', strtotime($to));

$where = "WHERE a.attendance_date BETWEEN '$from' AND '$to'";
if ($search) {
    $s = $conn->real_escape_string($search);
    $where .= " AND (s.full_name LIKE '%$s%' OR s.student_code LIKE '%$s%')";
}

$records = $conn->query("
    SELECT a.*, s.full_name, s.student_code, s.image_student, s.class_name
    FROM attendance a JOIN students s ON a.student_id=s.id
    $where ORDER BY a.attendance_date DESC, a.attendance_time ASC
");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/sider.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="ml-56 pt-14 p-6 fade-in">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Attendance Report</h2>
        <p class="text-gray-500 text-sm">Filter and view attendance records</p>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-xl card-shadow p-5 mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">From Date</label>
                <input type="date" name="from" value="<?= $from ?>"
                       class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">To Date</label>
                <input type="date" name="to" value="<?= $to ?>"
                       class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Search Student</label>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Name or code..."
                       class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
            </div>
            <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-medium px-5 py-2.5 rounded-xl text-sm transition flex items-center gap-2">
                <i class="fas fa-search"></i> Search
            </button>
            <a href="export_excel.php?from=<?= $from ?>&to=<?= $to ?>&search=<?= urlencode($search) ?>"
               class="bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2.5 rounded-xl text-sm transition flex items-center gap-2">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
        </form>
    </div>

    <div class="bg-white rounded-xl card-shadow overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <p class="text-sm text-gray-600">
                Found <strong><?= $records ? $records->num_rows : 0 ?></strong> records from <strong><?= date('d/m/Y', strtotime($from)) ?></strong> to <strong><?= date('d/m/Y', strtotime($to)) ?></strong>
            </p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Photo</th>
                        <th class="px-4 py-3 text-left">Student Code</th>
                        <th class="px-4 py-3 text-left">Full Name</th>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-left">Time</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if ($records && $records->num_rows > 0):
                        $i = 1;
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
                        <td class="px-4 py-3 text-gray-600"><?= date('d/m/Y', strtotime($row['attendance_date'])) ?></td>
                        <td class="px-4 py-3 text-gray-600"><?= date('h:i:s A', strtotime($row['attendance_time'])) ?></td>
                        <td class="px-4 py-3">
                            <?php if ($row['status']==='Present'): ?>
                            <span class="bg-green-100 text-green-700 text-xs px-2.5 py-1 rounded-full font-medium">Present</span>
                            <?php else: ?>
                            <span class="bg-red-100 text-red-600 text-xs px-2.5 py-1 rounded-full font-medium">Absent</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="7" class="text-center py-12 text-gray-400">
                        <i class="fas fa-chart-bar text-3xl mb-3 block opacity-30"></i>
                        No records found for the selected period.
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
