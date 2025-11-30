<?php
include 'components/connect.php';

if (isset($_COOKIE['id'])) {
    header('location:home.php');
    exit;
}

$message = [];

if (isset($_POST['submit'])) {
    $name = trim(filter_var($_POST['name'], FILTER_SANITIZE_STRING));
    $email = trim(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
    $pass = isset($_POST['pass']) ? $_POST['pass'] : '';
    $cpass = isset($_POST['cpass']) ? $_POST['cpass'] : '';

    if ($pass !== $cpass) {
        $message[] = 'Xác nhận mật khẩu không khớp!';
    } elseif (empty($name) || empty($email) || empty($pass)) {
        $message[] = 'Vui lòng điền đầy đủ thông tin bắt buộc.';
    } else {
        try {
            // Kiểm tra email đã tồn tại
            $check = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetchColumn() > 0) {
                $message[] = 'Email đã được đăng ký!';
            } else {
                // Hash mật khẩu
                $hashed = password_hash($pass, PASSWORD_DEFAULT);

                // Thực hiện INSERT: giả định users có cột user_id AUTO_INCREMENT (không chèn user_id thủ công)
                // Nếu bảng có cột image, lưu chuỗi rỗng theo yêu cầu (không cho upload ảnh)
                $cols_stmt = $conn->query("DESCRIBE users");
                $cols = $cols_stmt->fetchAll(PDO::FETCH_ASSOC);
                $col_names = array_column($cols, 'Field');
                $has_image_col = in_array('image', $col_names);

                if ($has_image_col) {
                    $insert = $conn->prepare("INSERT INTO users (name, email, password, image) VALUES (?, ?, ?, ?)");
                    $insert->execute([$name, $email, $hashed, '']);
                } else {
                    $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                    $insert->execute([$name, $email, $hashed]);
                }

                // Lấy ID tự động tạo (AUTO_INCREMENT). MySQL trả lastInsertId là số.
                $user_id = $conn->lastInsertId();

                // Nếu lastInsertId rỗng (driver không hỗ trợ), fallback: lấy record theo email
                if (empty($user_id)) {
                    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
                    $stmt->execute([$email]);
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($row) {
                        // ưu tiên trường user_id nếu có, sau đó id, cuối cùng cột đầu tiên
                        if (isset($row['user_id'])) $user_id = $row['user_id'];
                        elseif (isset($row['id'])) $user_id = $row['id'];
                        else {
                            $keys = array_keys($row);
                            $user_id = $row[$keys[0]];
                        }
                    }
                }

                if (empty($user_id)) {
                    // nếu vẫn không có id, báo lỗi
                    $message[] = 'Đăng ký thất bại (không xác định được user_id). Vui lòng liên hệ quản trị.';
                } else {
                    // Set cookie id với giá trị số (user_id) trong 30 ngày
                    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
                    $cookie_options = [
                        'expires' => time() + 60*60*24*30,
                        'path' => '/',
                        'secure' => $secure,
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ];
                    setcookie('id', $user_id, $cookie_options);

                    header('location:home.php');
                    exit();
                }
            }

        } catch (PDOException $e) {
            error_log('Register error: ' . $e->getMessage());
            $message[] = 'Lỗi máy chủ. Vui lòng thử lại sau.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Đăng ký</title>
<link rel="stylesheet" type="text/css" href="css/user_style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<div class="form-container">
    <form action="" method="post" class="register">
        <h3>Đăng ký ngay</h3>

        <div class="input-field">
            <p>Tên của bạn<span>*</span></p>
            <input type="text" name="name" maxlength="100" required placeholder="Nhập tên của bạn" class="box" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">
        </div>

        <div class="input-field">
            <p>Email<span>*</span></p>
            <input type="email" name="email" maxlength="50" required placeholder="Nhập email" class="box" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
        </div>

        <div class="input-field">
            <p>Mật khẩu<span>*</span></p>
            <input type="password" name="pass" maxlength="50" required placeholder="Nhập mật khẩu" class="box">
        </div>

        <div class="input-field">
            <p>Xác nhận mật khẩu<span>*</span></p>
            <input type="password" name="cpass" maxlength="50" required placeholder="Xác nhận mật khẩu" class="box">
        </div>

        <p class="link">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
        <input type="submit" name="submit" value="Đăng ký" class="btn">
    </form>
</div>

<!--sweetalert cdn link-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<?php include 'components/alert.php'; ?>

<?php
if (!empty($message)) {
    foreach ($message as $msg) {
        echo '<script>swal('.json_encode($msg).');</script>';
    }
}
?>
</body>
</html>