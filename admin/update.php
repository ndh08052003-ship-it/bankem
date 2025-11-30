<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header('location:login.php');
    exit();
}

if (isset($_POST['update'])) {

    $select_seller = $conn->prepare("SELECT * FROM sellers WHERE id = ? LIMIT 1");
    $select_seller->execute([$seller_id]);
    $fetch_seller = $select_seller->fetch(PDO::FETCH_ASSOC);

    $prev_pass = $fetch_seller['password'];
    $prev_image = $fetch_seller['image'];

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // update name
    if (!empty($name)) {
        $update_name = $conn->prepare("UPDATE sellers SET name = ? WHERE id = ?");
        $update_name->execute([$name, $seller_id]);
        $success_msg[] = 'Username updated successfully';
    }

    // update email
    if (!empty($email)) {
        $select_email = $conn->prepare("SELECT * FROM sellers WHERE email = ? AND id != ?");
        $select_email->execute([$email, $seller_id]);

        if ($select_email->rowCount() > 0) {
            $warning_msg[] = 'Email already exists';
        } else {
            $update_email = $conn->prepare("UPDATE sellers SET email = ? WHERE id = ?");
            $update_email->execute([$email, $seller_id]);
            $success_msg[] = 'Email updated successfully';
        }
    }

    // update image
    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $rename = unique_id() . '.' . $ext;
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_file/' . $rename;

    if (!empty($image)) {
        if ($image_size > 2000000) {
            $warning_msg[] = 'Image size is too large';
        } else {
            $update_image = $conn->prepare("UPDATE sellers SET image = ? WHERE id = ?");
            $update_image->execute([$rename, $seller_id]);
            move_uploaded_file($image_tmp_name, $image_folder);

            if ($prev_image != '' && $prev_image != $rename) {
                if (file_exists('../uploaded_file/' . $prev_image)) {
                    unlink('../uploaded_file/' . $prev_image);
                }
            }
            $success_msg[] = 'Image updated successfully';
        }
    }

    // update password
    $old_pass = filter_var($_POST['old_pass'], FILTER_SANITIZE_STRING);
    $new_pass = filter_var($_POST['new_pass'], FILTER_SANITIZE_STRING);
    $cpass = filter_var($_POST['cpass'], FILTER_SANITIZE_STRING);

    if (!empty($old_pass) || !empty($new_pass) || !empty($cpass)) {
        if ($old_pass != $prev_pass) {
            $warning_msg[] = 'Old password not matched';
        } elseif ($new_pass != $cpass) {
            $warning_msg[] = 'Confirm password not matched';
        } elseif (empty($new_pass)) {
            $warning_msg[] = 'Please enter a new password';
        } else {
            $update_pass = $conn->prepare("UPDATE sellers SET password = ? WHERE id = ?");
            $update_pass->execute([$new_pass, $seller_id]);
            $success_msg[] = 'Password updated successfully';
        }
    }
}

// Lấy lại dữ liệu mới nhất để hiển thị
$select_profile = $conn->prepare("SELECT * FROM sellers WHERE id = ? LIMIT 1");
$select_profile->execute([$seller_id]);
$fetch_seller = $select_profile->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Seller Profile</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>
<div class="main-container">
    <?php include '../components/admin_header.php'; ?>
    <section class="form-container">
        <div class="heading">
            <h1>Update Profile Details</h1>
            <img src="../image/separator-img.png">
        </div>
        <form action="" method="post" enctype="multipart/form-data" class="register">
            <div class="img-box">
                <img src="../uploaded_file/<?= htmlspecialchars($fetch_seller['image']); ?>" alt="Profile Picture">
            </div>
            <div class="flex">
                <div class="col">
                    <div class="input-field">
                        <p>Your Name <span>*</span></p>
                        <input type="text" name="name" value="<?= htmlspecialchars($fetch_seller['name']); ?>" class="box" required>
                    </div>
                    <div class="input-field">
                        <p>Your Email <span>*</span></p>
                        <input type="email" name="email" value="<?= htmlspecialchars($fetch_seller['email']); ?>" class="box" required>
                    </div>
                    <div class="input-field">
                        <p>Select Picture <span>*</span></p>
                        <input type="file" name="image" accept="image/*" class="box">
                    </div>
                </div>
                
                <div class="col">
                    <div class="input-field">
                        <p>Old Password <span>*</span></p>
                        <input type="password" name="old_pass" placeholder="Enter Your Old Password" class="box" required>
                    </div>
                    <div class="input-field">
                        <p>New Password <span>*</span></p>
                        <input type="password" name="new_pass" placeholder="Enter Your New Password" class="box" required>
                    </div>
                    <div class="input-field">
                        <p>Confirm Password <span>*</span></p>
                        <input type="password" name="cpass" placeholder="Confirm Your New Password" class="box" required>
                    </div>
                </div>
            </div>
            <div class="flex-btn">
                <input type="submit" name="update" value="Update Profile" class="btn">
            </div>
        </form>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../js/admin_script.js"></script>
<?php include '../components/alert.php'; ?>
</body>
</html>
