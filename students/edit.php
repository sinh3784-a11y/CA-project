<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$student = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
if (!$student) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code   = trim($_POST['student_code'] ?? '');
    $name   = trim($_POST['full_name'] ?? '');
    $gender = $_POST['gender'] ?? 'Male';
    $class  = trim($_POST['class_name'] ?? '');

    $img_name = $student['image_student'];
    if (!empty($_FILES['photo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $img_name = 'student_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/../asset/images/' . $img_name);
        }
    }

    $stmt = $conn->prepare("UPDATE students SET student_code=?,full_name=?,gender=?,class_name=?,image_student=? WHERE id=?");
    $stmt->bind_param('sssssi', $code, $name, $gender, $class, $img_name, $id);
    if ($stmt->execute()) {
        header('Location: index.php?msg=updated');
        exit;
    } else {
        $error = 'Update failed.';
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/sider.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="ml-56 pt-14 p-6 fade-in">
    <div class="flex items-center gap-3 mb-6">
        <a href="index.php" class="w-8 h-8 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg flex items-center justify-center transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Edit Student</h2>
            <p class="text-gray-500 text-sm">Update student information</p>
        </div>
    </div>

    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl card-shadow p-6">
            <form method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Student Code</label>
                            <input type="text" name="student_code" value="<?= htmlspecialchars($student['student_code']) ?>"
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>"
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Gender</label>
                            <select name="gender" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                                <option value="Male"   <?= $student['gender']==='Male'?'selected':'' ?>>Male</option>
                                <option value="Female" <?= $student['gender']==='Female'?'selected':'' ?>>Female</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Class</label>
                            <select name="class_name" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                                <?php foreach (['IT-1A','IT-1B','IT-2A','IT-2B','IT-3A','IT-3B','CS-1','CS-2','CS-3'] as $cls): ?>
                                <option value="<?= $cls ?>" <?= $student['class_name']===$cls?'selected':'' ?>><?= $cls ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Photo</label>
                            <input type="file" name="photo" accept="image/*" onchange="previewImg(this)"
                                   class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                        </div>
                    </div>

                    <div class="flex flex-col items-center justify-center gap-4">
                        <div class="w-32 h-36 border-2 border-gray-200 rounded-xl overflow-hidden bg-gray-50">
                            <?php if ($student['image_student']): ?>
                            <img id="preview" src="/smart_attendance/asset/images/<?= htmlspecialchars($student['image_student']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                            <img id="preview" src="#" alt="" class="hidden w-full h-full object-cover">
                            <div id="preview-placeholder" class="w-full h-full flex items-center justify-center text-gray-300 flex-col">
                                <i class="fas fa-user text-3xl mb-2"></i>
                                <span class="text-xs">Photo</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($student['qr_image']): ?>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 mb-2">QR Code</p>
                            <img src="/smart_attendance/asset/images/<?= htmlspecialchars($student['qr_image']) ?>" class="w-20 h-20 mx-auto border border-gray-200 rounded-lg">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex gap-3 mt-6 pt-5 border-t border-gray-100">
                    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-medium px-6 py-2.5 rounded-xl text-sm transition shadow">
                        <i class="fas fa-save mr-2"></i>Update Student
                    </button>
                    <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-medium px-6 py-2.5 rounded-xl text-sm transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
function previewImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('preview');
            const ph  = document.getElementById('preview-placeholder');
            img.src = e.target.result;
            img.classList.remove('hidden');
            if (ph) ph.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
