<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code   = trim($_POST['student_code'] ?? '');
    $name   = trim($_POST['full_name'] ?? '');
    $gender = $_POST['gender'] ?? 'Male';
    $class  = trim($_POST['class_name'] ?? '');

    if (!$code || !$name) {
        $error = 'Student code and full name are required.';
    } else {
        $chk = $conn->prepare("SELECT id FROM students WHERE student_code=?");
        $chk->bind_param('s', $code);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $error = 'Student code already exists!';
        } else {
            // Create images folder if not exists
            $img_dir = __DIR__ . '/../asset/images/';
            if (!is_dir($img_dir)) mkdir($img_dir, 0777, true);

            // Upload photo
            $img_name = '';
            if (!empty($_FILES['photo']['name'])) {
                $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                    $img_name = 'student_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['photo']['tmp_name'], $img_dir . $img_name);
                }
            }

            // Generate QR via cURL
            $qr_filename = '';
            $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($code) . "&format=png";
            $ch = curl_init($qr_url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_FOLLOWLOCATION => true,
            ]);
            $qr_data  = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($qr_data && $http_code == 200) {
                $qr_filename = 'qr_' . $code . '.png';
                file_put_contents($img_dir . $qr_filename, $qr_data);
            }

            $stmt = $conn->prepare("INSERT INTO students (student_code,full_name,gender,class_name,image_student,qr_image) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('ssssss', $code, $name, $gender, $class, $img_name, $qr_filename);
            if ($stmt->execute()) {
                header('Location: index.php?msg=added');
                exit;
            } else {
                $error = 'Database error: ' . $conn->error;
            }
        }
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
            <h2 class="text-xl font-bold text-gray-800">Add Student</h2>
            <p class="text-gray-500 text-sm">Register new student — QR auto-generated</p>
        </div>
    </div>

    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl card-shadow p-6">
            <form method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Left: Form Fields -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Student Code <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="student_code" id="inp_code"
                                   placeholder="e.g. ST006"
                                   value="<?= htmlspecialchars($_POST['student_code'] ?? '') ?>"
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                            <p class="text-xs text-gray-400 mt-1"><i class="fas fa-info-circle mr-1"></i>QR code generated from this code</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="full_name"
                                   placeholder="Enter full name"
                                   value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"/>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Gender</label>
                            <select name="gender" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                                <option value="Male"   <?= (($_POST['gender']??'Male')==='Male')?'selected':'' ?>>Male</option>
                                <option value="Female" <?= (($_POST['gender']??'')==='Female')?'selected':'' ?>>Female</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Class</label>
                            <select name="class_name" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                                <option value="">-- Select Class --</option>
                                <?php foreach (['IT-1A','IT-1B','IT-2A','IT-2B','IT-3A','IT-3B','CS-1','CS-2','CS-3'] as $cls): ?>
                                <option value="<?= $cls ?>" <?= (($_POST['class_name']??'')===$cls)?'selected':'' ?>><?= $cls ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Student Photo</label>
                            <input type="file" name="photo" accept="image/*" onchange="previewImg(this)"
                                   class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"/>
                        </div>
                    </div>

                    <!-- Right: Previews -->
                    <div class="flex flex-col items-center gap-5">

                        <!-- Photo Preview -->
                        <div class="w-full">
                            <p class="text-xs font-semibold text-gray-500 text-center mb-2 uppercase tracking-wide">Photo Preview</p>
                            <div class="w-28 h-32 border-2 border-dashed border-gray-200 rounded-xl overflow-hidden bg-gray-50 mx-auto flex items-center justify-center">
                                <img id="preview" src="#" alt="" class="hidden w-full h-full object-cover">
                                <div id="preview-ph" class="text-center text-gray-300">
                                    <i class="fas fa-user text-4xl block mb-1"></i>
                                    <span class="text-xs">No photo</span>
                                </div>
                            </div>
                        </div>

                        <!-- QR Preview -->
                        <div class="w-full">
                            <p class="text-xs font-semibold text-gray-500 text-center mb-2 uppercase tracking-wide">QR Code Preview</p>
                            <div class="bg-white border-2 border-blue-200 rounded-xl p-3 mx-auto w-fit shadow-sm">
                                <img id="qr-preview"
                                     src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=STUDENT_CODE"
                                     class="w-32 h-32 opacity-20" id="qr-preview" alt="QR">
                            </div>
                            <p class="text-xs text-gray-400 text-center mt-2">
                                <i class="fas fa-sync-alt mr-1"></i>Updates as you type code
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Info -->
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 mt-5 flex gap-2">
                    <i class="fas fa-qrcode text-blue-500 mt-0.5 flex-shrink-0"></i>
                    <p class="text-xs text-blue-600">QR Code is auto-generated from Student Code and saved to server. Print and give to student for ESP32-CAM scanning.</p>
                </div>

                <div class="flex gap-3 mt-5 pt-5 border-t border-gray-100">
                    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition shadow flex items-center gap-2">
                        <i class="fas fa-qrcode"></i> Save & Generate QR
                    </button>
                    <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-medium px-6 py-2.5 rounded-xl text-sm transition flex items-center gap-2">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
// Live QR preview
const codeInput = document.getElementById('inp_code');
const qrImg     = document.getElementById('qr-preview');

codeInput.addEventListener('input', function() {
    const code = this.value.trim();
    if (code.length > 0) {
        qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=' + encodeURIComponent(code);
        qrImg.classList.remove('opacity-20');
        qrImg.classList.add('opacity-100');
    } else {
        qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=STUDENT_CODE';
        qrImg.classList.remove('opacity-100');
        qrImg.classList.add('opacity-20');
    }
});

// Photo preview
function previewImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('preview');
            const ph  = document.getElementById('preview-ph');
            img.src = e.target.result;
            img.classList.remove('hidden');
            ph.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
