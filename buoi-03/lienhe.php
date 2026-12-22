<?php
$hoten   = "";
$email   = "";
$chude   = "Hỗ trợ kỹ thuật";
$noidung = "";
$errors  = [];
$success = "";
$uploadedImagePath = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hoten   = trim($_POST['hoten'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $chude   = trim($_POST['chude'] ?? '');
    $noidung = trim($_POST['noidung'] ?? '');

    // Kiểm tra Họ tên không rỗng
    if ($hoten === '') {
        $errors['hoten'] = "Họ tên không được để trống.";
    }

    // Kiểm tra Email không rỗng và đúng định dạng
    if ($email === '') {
        $errors['email'] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email không đúng định dạng (ví dụ: name@domain.com).";
    }

    // Kiểm tra Nội dung không rỗng và từ 10 đến 500 ký tự
    $doDaiNoiDung = mb_strlen($noidung, 'UTF-8');
    if ($noidung === '') {
        $errors['noidung'] = "Nội dung phải từ 10 đến 500 ký tự.";
    } elseif ($doDaiNoiDung < 10 || $doDaiNoiDung > 500) {
        $errors['noidung'] = "Nội dung phải từ 10 đến 500 ký tự (hiện tại: {$doDaiNoiDung} ký tự).";
    }

    // 3 kiểm tra bắt buộc cho Upload ảnh đại diện
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors['avatar'] = "Vui lòng chọn một ảnh đại diện.";
    } elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        $errors['avatar'] = "Có lỗi xảy ra trong quá trình tải ảnh lên.";
    } else {
        $fileTmpPath = $_FILES['avatar']['tmp_name'];
        $fileName    = $_FILES['avatar']['name'];
        $fileSize    = $_FILES['avatar']['size'];
        $fileExt     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($fileExt, $allowedExtensions)) {
            $errors['avatar'] = "Chỉ chấp nhận file ảnh có định dạng JPG, JPEG, PNG hoặc GIF.";
        }

        $maxSize = 2 * 1024 * 1024;
        if ($fileSize > $maxSize) {
            $errors['avatar'] = "Dung lượng ảnh không được vượt quá 2MB.";
        }
    }

    if (empty($errors)) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newFileName = time() . "_" . uniqid() . "." . $fileExt;
        $destPath    = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $uploadedImagePath = $destPath;
            $success = "Gửi liên hệ thành công! Cảm ơn bạn đã phản hồi.";
        } else {
            $errors['avatar'] = "Không thể lưu ảnh vào thư mục uploads/.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-card">
    <h1>Liên hệ</h1>
    <p class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <?php if ($success !== ""): ?>
        <div class="alert-success">
            <strong><?= htmlspecialchars($success) ?></strong><br>
            Họ tên: <?= htmlspecialchars($hoten) ?><br>
            Email: <?= htmlspecialchars($email) ?><br>
            Chủ đề: <?= htmlspecialchars($chude) ?><br>
            Nội dung: <?= nl2br(htmlspecialchars($noidung)) ?>
            <?php if ($uploadedImagePath !== ""): ?>
                <div class="avatar-preview">
                    <img src="<?= htmlspecialchars($uploadedImagePath) ?>" alt="Ảnh đại diện">
                    <span>Ảnh đại diện đã tải lên thành công.</span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" novalidate>
        <div class="form-group">
            <label for="hoten">Họ tên</label>
            <input
                type="text"
                id="hoten"
                name="hoten"
                class="form-control <?= isset($errors['hoten']) ? 'is-invalid' : '' ?>"
                placeholder="Nhập họ tên..."
                value="<?= htmlspecialchars($hoten) ?>"
            >
            <?php if (isset($errors['hoten'])): ?>
                <span class="error-text"><?= htmlspecialchars($errors['hoten']) ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                placeholder="example@edu.vn"
                value="<?= htmlspecialchars($email) ?>"
            >
            <?php if (isset($errors['email'])): ?>
                <span class="error-text"><?= htmlspecialchars($errors['email']) ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="chude">Chủ đề</label>
            <select id="chude" name="chude" class="form-control">
                <?php
                $dsChuDe = ["Hỗ trợ kỹ thuật", "Tư vấn khóa học", "Góp ý phản hồi", "Khác"];
                foreach ($dsChuDe as $item) {
                    $selected = ($chude === $item) ? "selected" : "";
                    echo "<option value=\"" . htmlspecialchars($item) . "\" $selected>" . htmlspecialchars($item) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="avatar">Ảnh đại diện (JPG, PNG, GIF - tối đa 2MB)</label>
            <input
                type="file"
                id="avatar"
                name="avatar"
                class="form-control <?= isset($errors['avatar']) ? 'is-invalid' : '' ?>"
                accept=".jpg,.jpeg,.png,.gif"
            >
            <?php if (isset($errors['avatar'])): ?>
                <span class="error-text"><?= htmlspecialchars($errors['avatar']) ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="noidung">Nội dung</label>
            <textarea
                id="noidung"
                name="noidung"
                class="form-control <?= isset($errors['noidung']) ? 'is-invalid' : '' ?>"
                placeholder="Nhập nội dung liên hệ..."
            ><?= htmlspecialchars($noidung) ?></textarea>
            <?php if (isset($errors['noidung'])): ?>
                <span class="error-text"><?= htmlspecialchars($errors['noidung']) ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-submit">Gửi liên hệ</button>
    </form>
</div>

</body>
</html>