<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id    = $_SESSION['admin_id'];
$admin = $conn->query("SELECT * FROM admins WHERE id=$id")->fetch_assoc();
$msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_name    = trim($_POST['school_name'] ?? '');
    $school_address = trim($_POST['school_address'] ?? '');
    $school_phone   = trim($_POST['school_phone'] ?? '');
    $school_email   = trim($_POST['school_email'] ?? '');

    $stmt = $conn->prepare("UPDATE admins SET school_name=?, school_address=?, school_phone=?, school_email=? WHERE id=?");
    $stmt->bind_param('ssssi', $school_name, $school_address, $school_phone, $school_email, $id);
    $stmt->execute();

    $admin['school_name']    = $school_name;
    $admin['school_address'] = $school_address;
    $admin['school_phone']   = $school_phone;
    $admin['school_email']   = $school_email;
    $msg = 'Settings saved successfully!';
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/sider.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="ml-56 pt-14 p-6 fade-in">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">System Settings</h2>
        <p class="text-gray-500 text-sm">Configure school information</p>
    </div>

    <div class="max-w-xl">
        <?php if ($msg): ?>
        <div class="bg-green-50 border border-green-200 text-green-600 text-sm rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl card-shadow p-6">
            <div class="flex items-center gap-3 pb-5 border-b border-gray-100 mb-5">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-school text-blue-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">School Information</h3>
                    <p class="text-gray-500 text-xs">Update your institution details</p>
                </div>
            </div>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">School Name</label>
                    <input type="text" name="school_name" value="<?= htmlspecialchars($admin['school_name'] ?? 'SETEC Institute') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Address</label>
                    <input type="text" name="school_address" value="<?= htmlspecialchars($admin['school_address'] ?? 'Phnom Penh, Cambodia') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1.5">Phone</label>
                        <input type="text" name="school_phone" value="<?= htmlspecialchars($admin['school_phone'] ?? '012 345 678') ?>"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1.5">Email</label>
                        <input type="email" name="school_email" value="<?= htmlspecialchars($admin['school_email'] ?? 'info@setec.edu.kh') ?>"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                    </div>
                </div>

                <!-- Current Info Display -->
                <div class="bg-gray-50 rounded-xl p-4 mt-4 text-sm text-gray-600 space-y-2 border border-gray-100">
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-xs">School Name</span>
                        <span class="font-medium text-xs"><?= htmlspecialchars($admin['school_name'] ?? 'SETEC Institute') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-xs">Address</span>
                        <span class="font-medium text-xs"><?= htmlspecialchars($admin['school_address'] ?? 'Phnom Penh, Cambodia') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-xs">Phone</span>
                        <span class="font-medium text-xs"><?= htmlspecialchars($admin['school_phone'] ?? '012 345 678') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-xs">Email</span>
                        <span class="font-medium text-xs"><?= htmlspecialchars($admin['school_email'] ?? 'info@setec.edu.kh') ?></span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-medium py-2.5 rounded-xl text-sm transition shadow mt-4">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
            </form>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
