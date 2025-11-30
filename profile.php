<?php
include 'components/connect.php';

if (isset($_COOKIE['id'])) {
    $user_id = $_COOKIE['id'];
} else {
    $user_id = '';
    header('location:login.php');
    exit();
}

$success_msg = [];
$warning_msg = [];

// fetch current profile
$select_profile = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

if (!$fetch_profile) {
    header('location:login.php');
    exit();
}

if (isset($_POST['update'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // update name
    if (!empty($name) && $name !== $fetch_profile['name']) {
        $update_name = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
        $update_name->execute([$name, $user_id]);
        $success_msg[] = 'Name updated successfully';
    }

    // update email
    if (!empty($email) && $email !== $fetch_profile['email']) {
        $select_email = $conn->prepare("SELECT * FROM users WHERE email = ? AND id != ?");
        $select_email->execute([$email, $user_id]);

        if ($select_email->rowCount() > 0) {
            $warning_msg[] = 'Email already exists';
        } else {
            $update_email = $conn->prepare("UPDATE users SET email = ? WHERE id = ?");
            $update_email->execute([$email, $user_id]);
            $success_msg[] = 'Email updated successfully';
        }
    }

    // update password
    $old_pass = isset($_POST['old_pass']) ? trim($_POST['old_pass']) : '';
    $new_pass = isset($_POST['new_pass']) ? trim($_POST['new_pass']) : '';
    $cpass = isset($_POST['cpass']) ? trim($_POST['cpass']) : '';

    if ($old_pass !== '' || $new_pass !== '' || $cpass !== '') {
        if ($old_pass === '' || $new_pass === '' || $cpass === '') {
            $warning_msg[] = 'Please fill all password fields to change password';
        } else {
            $prev_pass = $fetch_profile['password'];
            $old_matches = false;
            if (password_verify($old_pass, $prev_pass)) {
                $old_matches = true;
            } elseif ($old_pass === $prev_pass) {
                $old_matches = true;
            }

            if (!$old_matches) {
                $warning_msg[] = 'Old password not matched';
            } elseif ($new_pass !== $cpass) {
                $warning_msg[] = 'Confirm password not matched';
            } else {
                $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                $update_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update_pass->execute([$hashed, $user_id]);
                $success_msg[] = 'Password updated successfully';
            }
        }
    }

    // refresh profile data
    $select_profile->execute([$user_id]);
    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link rel="stylesheet" href="css/user_style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="seller-profile">
    <div class="heading">
        <h1>My Profile</h1>
        <img src="image/separator-img.png" alt="">
    </div>

    <div class="details">
        <div class="seller">
            <?php if (!empty($fetch_profile['image'])): ?>
                <img src="uploaded_file/<?= htmlspecialchars($fetch_profile['image']); ?>" alt="Profile">
            <?php else: ?>
                <img src="image/default_user.png" alt="Profile">
            <?php endif; ?>
            <h3><?= htmlspecialchars($fetch_profile['name']); ?></h3>
            <span><?= htmlspecialchars($fetch_profile['email']); ?></span>
        </div>

        <form action="" method="post" class="register">
            <div class="input-field">
                <p>Your Name <span>*</span></p>
                <input type="text" name="name" value="<?= htmlspecialchars($fetch_profile['name']); ?>" class="box" required>
            </div>
            <div class="input-field">
                <p>Your Email <span>*</span></p>
                <input type="email" name="email" value="<?= htmlspecialchars($fetch_profile['email']); ?>" class="box" required>
            </div>

            <!-- Avatar upload removed -->

            <div class="input-field">
                <p>Old Password</p>
                <input type="password" name="old_pass" placeholder="Enter old password" class="box">
            </div>
            <div class="input-field">
                <p>New Password</p>
                <input type="password" name="new_pass" placeholder="Enter new password" class="box">
            </div>
            <div class="input-field">
                <p>Confirm Password</p>
                <input type="password" name="cpass" placeholder="Confirm new password" class="box">
            </div>

            <div class="flex-btn">
                <input type="submit" name="update" value="Update Profile" class="btn">
            </div>
        </form>
    </div>
</section>

<?php include 'components/footer.php'; ?>

<!--sweetalert-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<?php include 'components/alert.php'; ?>

<?php
foreach ($warning_msg as $msg) {
    echo '<script>swal("Warning", '.json_encode($msg).', "warning");</script>';
}
foreach ($success_msg as $msg) {
    echo '<script>swal("Success", '.json_encode($msg).', "success");</script>';
}
?>
</body>
</html>