<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id    = $_SESSION['admin_id'];
$admin = $conn->query("SELECT * FROM admins WHERE id=$id")->fetch_assoc();
$msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $new_pass  = trim($_POST['new_password'] ?? '');

    if ($new_pass) {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $conn->prepare("UPDATE admins SET full_name=?, email=?, password=? WHERE id=?")->execute_bind('sssi', $full_name, $email, $hashed, $id);
        $stmt = $conn->prepare("UPDATE admins SET full_name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param('sssi', $full_name, $email, $hashed, $id);
    } else {
        $stmt = $conn->prepare("UPDATE admins SET full_name=?, email=? WHERE id=?");
        $stmt->bind_param('ssi', $full_name, $email, $id);
    }
    $stmt->execute();
    $_SESSION['admin_name'] = $full_name;
    $admin['full_name'] = $full_name;
    $admin['email'] = $email;
    $msg = 'Profile updated successfully!';
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/sider.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="ml-56 pt-14 p-6 fade-in">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Admin Profile</h2>
        <p class="text-gray-500 text-sm">Manage your account information</p>
    </div>

    <div class="max-w-xl">
        <?php if ($msg): ?>
        <div class="bg-green-50 border border-green-200 text-green-600 text-sm rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl card-shadow overflow-hidden">
            <!-- Profile Header -->
            <div class="bg-gradient-to-r from-blue-700 to-blue-900 p-6 text-white text-center">
                <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 border-2 border-white/40">
                    <i class="fas fa-user-tie text-3xl"></i>
                </div>
                <h3 class="font-bold text-lg"><?= htmlspecialchars($admin['full_name']) ?></h3>
                <p class="text-blue-200 text-sm">@<?= htmlspecialchars($admin['username']) ?></p>
            </div>

            <form method="POST" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Username</label>
                        <input type="text" value="<?= htmlspecialchars($admin['username']) ?>" readonly
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500"/>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Full Name</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($admin['full_name']) ?>"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($admin['email'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">New Password <span class="text-gray-400">(leave blank to keep current)</span></label>
                    <input type="password" name="new_password" placeholder="Enter new password"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                </div>
                <div class="pt-3 border-t border-gray-100">
                    <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-medium py-2.5 rounded-xl text-sm transition shadow">
                        <i class="fas fa-save mr-2"></i>Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
