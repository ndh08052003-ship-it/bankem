<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    header('location:login.php');
    exit();
}

$success_msg = [];
$warning_msg = [];

if (isset($_POST['update'])) {

    $select_seller = $conn->prepare("SELECT * FROM sellers WHERE id = ? LIMIT 1");
    $select_seller->execute([$seller_id]);
    $fetch_seller = $select_seller->fetch(PDO::FETCH_ASSOC);

    $prev_pass = $fetch_seller['password'];
    $prev_image = $fetch_seller['image'] ?? '';

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // update name
    if (!empty($name) && $name !== $fetch_seller['name']) {
        $update_name = $conn->prepare("UPDATE sellers SET name = ? WHERE id = ?");
        $update_name->execute([$name, $seller_id]);
        $success_msg[] = 'Cập nhật tên thành công';
    }

    // update email
    if (!empty($email) && $email !== $fetch_seller['email']) {
        $select_email = $conn->prepare("SELECT * FROM sellers WHERE email = ? AND id != ?");
        $select_email->execute([$email, $seller_id]);

        if ($select_email->rowCount() > 0) {
            $warning_msg[] = 'Email đã tồn tại';
        } else {
            $update_email = $conn->prepare("UPDATE sellers SET email = ? WHERE id = ?");
            $update_email->execute([$email, $seller_id]);
            $success_msg[] = 'Cập nhật email thành công';
        }
    }

    // ====== xử lý upload ảnh seller (bật lại) ======
    if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_size = $_FILES['image']['size'];
        $image_error = $_FILES['image']['error'];

        // kiểm tra lỗi upload
        if ($image_error !== UPLOAD_ERR_OK) {
            $warning_msg[] = 'Lỗi upload ảnh (code: ' . $image_error . ')';
        } else {
            // kiểm tra extension
            $allowed = ['jpg','jpeg','png','gif','webp'];
            $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $warning_msg[] = 'Định dạng ảnh không được hỗ trợ. Vui lòng dùng jpg, png, gif hoặc webp.';
            } elseif ($image_size > 2 * 1024 * 1024) {
                $warning_msg[] = 'Kích thước ảnh vượt quá 2MB.';
            } else {
                // đổi tên file để tránh trùng lặp
                $new_name = uniqid('seller_', true) . '.' . $ext;
                $dest = '../uploaded_file/' . $new_name;

                if (move_uploaded_file($image_tmp, $dest)) {
                    // cập nhật DB
                    $update_image = $conn->prepare("UPDATE sellers SET image = ? WHERE id = ?");
                    $update_image->execute([$new_name, $seller_id]);

                    // xóa ảnh cũ nếu có
                    if (!empty($prev_image) && file_exists('../uploaded_file/' . $prev_image)) {
                        @unlink('../uploaded_file/' . $prev_image);
                    }

                    $success_msg[] = 'Cập nhật ảnh thành công';
                } else {
                    $warning_msg[] = 'Không thể lưu file ảnh lên server.';
                }
            }
        }
    }
    // ===== end upload seller image =====

    // update password
    $old_pass = isset($_POST['old_pass']) ? trim($_POST['old_pass']) : '';
    $new_pass = isset($_POST['new_pass']) ? trim($_POST['new_pass']) : '';
    $cpass = isset($_POST['cpass']) ? trim($_POST['cpass']) : '';

    if ($old_pass !== '' || $new_pass !== '' || $cpass !== '') {
        if ($old_pass === '' || $new_pass === '' || $cpass === '') {
            $warning_msg[] = 'Vui lòng điền đầy đủ các trường mật khẩu để đổi mật khẩu';
        } else {
            $old_matches = false;
            if (password_verify($old_pass, $prev_pass)) $old_matches = true;
            elseif ($old_pass === $prev_pass) $old_matches = true;

            if (!$old_matches) {
                $warning_msg[] = 'Mật khẩu cũ không đúng';
            } elseif ($new_pass !== $cpass) {
                $warning_msg[] = 'Mật khẩu xác nhận không khớp';
            } else {
                $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                $update_pass = $conn->prepare("UPDATE sellers SET password = ? WHERE id = ?");
                $update_pass->execute([$hashed, $seller_id]);
                $success_msg[] = 'Đổi mật khẩu thành công';
            }
        }
    }

    // reload profile
    $select_profile = $conn->prepare("SELECT * FROM sellers WHERE id = ? LIMIT 1");
    $select_profile->execute([$seller_id]);
    $fetch_seller = $select_profile->fetch(PDO::FETCH_ASSOC);
}

// hiển thị form (chú ý form cần enctype multipart/form-data)
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cập nhật hồ sơ</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
</head>
<body>
<div class="main-container">
    <?php include '../components/admin_header.php'; ?>
    <section class="form-container">
        <div class="heading">
            <h1>Cập nhật thông tin</h1>
            <img src="../image/separator-img.png" alt="">
        </div>
        <form action="" method="post" class="register" enctype="multipart/form-data">
            <div class="img-box">
                <?php if (!empty($fetch_seller['image'])): ?>
                    <img src="../uploaded_file/<?= htmlspecialchars($fetch_seller['image']); ?>" alt="Ảnh đại diện">
                <?php else: ?>
                    <img src="../image/default_user.png" alt="Ảnh đại diện">
                <?php endif; ?>
            </div>
            <div class="flex">
                <div class="col">
                    <div class="input-field">
                        <p>Tên <span>*</span></p>
                        <input type="text" name="name" value="<?= htmlspecialchars($fetch_seller['name']); ?>" class="box" required>
                    </div>
                    <div class="input-field">
                        <p>Email <span>*</span></p>
                        <input type="email" name="email" value="<?= htmlspecialchars($fetch_seller['email']); ?>" class="box" required>
                    </div>
                    <div class="input-field">
                        <p>Chọn ảnh đại diện</p>
                        <input type="file" name="image" accept="image/*" class="box">
                    </div>
                </div>

                <div class="col">
                    <div class="input-field">
                        <p>Mật khẩu cũ</p>
                        <input type="password" name="old_pass" placeholder="Nhập mật khẩu cũ" class="box">
                    </div>
                    <div class="input-field">
                        <p>Mật khẩu mới</p>
                        <input type="password" name="new_pass" placeholder="Nhập mật khẩu mới" class="box">
                    </div>
                    <div class="input-field">
                        <p>Xác nhận mật khẩu</p>
                        <input type="password" name="cpass" placeholder="Xác nhận mật khẩu" class="box">
                    </div>
                </div>
            </div>
            <div class="flex-btn">
                <input type="submit" name="update" value="Cập nhật" class="btn">
            </div>
        </form>
    </section>
</div>

<?php
foreach ($warning_msg as $msg) {
    echo '<script>swal("Cảnh báo", '.json_encode($msg).', "warning");</script>';
}
foreach ($success_msg as $msg) {
    echo '<script>swal("Thành công", '.json_encode($msg).', "success");</script>';
}
?>
</body>
</html>