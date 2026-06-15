<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header('Location: index.php?msg=deleted');
    exit;
}

$search = trim($_GET['search'] ?? '');
$where  = '';
if ($search) {
    $s = $conn->real_escape_string($search);
    $where = "WHERE student_code LIKE '%$s%' OR full_name LIKE '%$s%' OR class_name LIKE '%$s%'";
}
$students = $conn->query("SELECT * FROM students $where ORDER BY id ASC");
$msg = $_GET['msg'] ?? '';
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/sider.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="ml-56 pt-14 p-6 fade-in">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Students List</h2>
            <p class="text-gray-500 text-sm">Manage all students</p>
        </div>
        <a href="add.php" class="bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-xl flex items-center gap-2 transition shadow">
            <i class="fas fa-plus"></i> Add Student
        </a>
    </div>

    <?php if ($msg === 'deleted'): ?>
    <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
        <i class="fas fa-trash"></i> Student deleted successfully.
    </div>
    <?php elseif ($msg === 'added'): ?>
    <div class="bg-green-50 border border-green-200 text-green-600 text-sm rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
        <i class="fas fa-check-circle"></i> Student added successfully.
    </div>
    <?php elseif ($msg === 'updated'): ?>
    <div class="bg-blue-50 border border-blue-200 text-blue-600 text-sm rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
        <i class="fas fa-check-circle"></i> Student updated successfully.
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl card-shadow overflow-hidden">
        <!-- Search Bar -->
        <div class="p-4 border-b border-gray-100">
            <form method="GET" class="relative max-w-sm">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fas fa-search text-sm"></i></span>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search student..."
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left w-10">No</th>
                        <th class="px-4 py-3 text-left w-14">Photo</th>
                        <th class="px-4 py-3 text-left">Student Code</th>
                        <th class="px-4 py-3 text-left">Full Name</th>
                        <th class="px-4 py-3 text-left">Class</th>
                        <th class="px-4 py-3 text-left">Gender</th>
                        <th class="px-4 py-3 text-left">QR Code</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if ($students && $students->num_rows > 0):
                        $i = 1;
                        while ($row = $students->fetch_assoc()): ?>
                    <tr class="table-row">
                        <td class="px-4 py-3 text-gray-500"><?= $i++ ?></td>
                        <td class="px-4 py-3">
                            <?php if ($row['image_student']): ?>
                            <img src="/smart_attendance/asset/images/<?= htmlspecialchars($row['image_student']) ?>" class="w-9 h-9 rounded-full object-cover border-2 border-gray-100">
                            <?php else: ?>
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-400 to-blue-700 flex items-center justify-center text-white text-xs font-bold">
                                <?= strtoupper(substr($row['full_name'],0,1)) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 font-medium text-blue-700"><?= htmlspecialchars($row['student_code']) ?></td>
                        <td class="px-4 py-3 font-medium text-gray-800"><?= htmlspecialchars($row['full_name']) ?></td>
                        <td class="px-4 py-3">
                            <span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full font-medium"><?= htmlspecialchars($row['class_name']) ?></span>
                        </td>
                        <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($row['gender']) ?></td>
                        <td class="px-4 py-3">
                            <?php if ($row['qr_image']): ?>
                            <img src="/smart_attendance/asset/images/<?= htmlspecialchars($row['qr_image']) ?>" class="w-10 h-10 object-contain">
                            <?php else: ?>
                            <span class="text-gray-400 text-xs">No QR</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="w-8 h-8 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg flex items-center justify-center transition">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <a href="index.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')"
                                   class="w-8 h-8 bg-red-100 hover:bg-red-200 text-red-500 rounded-lg flex items-center justify-center transition">
                                    <i class="fas fa-trash text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="8" class="text-center py-12 text-gray-400">
                        <i class="fas fa-users text-3xl mb-3 block opacity-30"></i>
                        No students found.
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
