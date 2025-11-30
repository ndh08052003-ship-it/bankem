<?php
include 'components/connect.php';

$message = [];
// Bật chế độ debug = true để in lỗi chi tiết (chỉ bật khi phát triển)
$DEBUG = false;

if (isset($_POST['submit'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $pass = isset($_POST['pass']) ? $_POST['pass'] : '';

    try {
        // Lấy user theo email
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            $message[] = 'Email hoặc mật khẩu không đúng';
        } else {
            // Tìm tên cột id trong row (ưu tiên user_id rồi id)
            $id_col = null;
            if (isset($row['user_id'])) $id_col = 'user_id';
            elseif (isset($row['id'])) $id_col = 'id';
            else {
                // lấy cột đầu tiên nếu không có user_id/id
                $cols = array_keys($row);
                $id_col = $cols[0];
            }

            $user_id = $row[$id_col];

            $stored = isset($row['password']) ? $row['password'] : '';

            $password_ok = false;
            $rehash_needed = false;

            if ($stored !== '' && password_verify($pass, $stored)) {
                $password_ok = true;
                if (password_needs_rehash($stored, PASSWORD_DEFAULT)) $rehash_needed = true;
            } else {
                // fallback: nếu DB lưu plaintext, so sánh trực tiếp
                if ($pass !== '' && $stored !== '' && $pass === $stored) {
                    $password_ok = true;
                    $rehash_needed = true; // đánh dấu để hash lại
                }
            }

            if ($password_ok) {
                if ($rehash_needed) {
                    $new_hash = password_hash($pass, PASSWORD_DEFAULT);
                    // cập nhật password đã hash
                    $update = $conn->prepare("UPDATE users SET password = ? WHERE " . $id_col . " = ?");
                    $update->execute([$new_hash, $user_id]);
                }

                // Set cookie 'id' (sử dụng giá trị số theo thứ tự user_id)
                $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
                $cookie_options = [
                    'expires' => time() + 60*60*24*30,
                    'path' => '/',
                    'secure' => $secure,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ];
                // chuyển $user_id sang string/number
                setcookie('id', (string)$user_id, $cookie_options);

                header('Location: home.php');
                exit();
            } else {
                $message[] = 'Email hoặc mật khẩu không đúng';
            }
        }
    } catch (PDOException $e) {
        if ($DEBUG) {
            $message[] = 'Lỗi DB: ' . $e->getMessage();
        } else {
            error_log('Login DB error: ' . $e->getMessage());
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
    <title>Đăng nhập</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
</head>
<body>
<div class="form-container">
    <form action="" method="post" class="login">
        <h3>Đăng nhập</h3>

        <div class="input-field">
            <p>Email của bạn<span>*</span></p>
            <input type="email" name="email" placeholder="Nhập email" maxlength="50" required class="box">
        </div>

        <div class="input-field">
            <p>Mật khẩu<span>*</span></p>
            <input type="password" name="pass" placeholder="Nhập mật khẩu" maxlength="50" required class="box">
        </div>

        <p class="link">Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
        <input type="submit" name="submit" value="Đăng nhập" class="btn">
    </form>
</div>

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