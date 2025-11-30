<?php
include 'connect.php';

// Xóa cookie
setcookie('seller_id', '', time() - 3600, '/');
unset($_COOKIE['seller_id']);

// Nếu bạn dùng session (nếu có)
if(session_status() === PHP_SESSION_ACTIVE){
    session_destroy();
}

// Chuyển về trang login
header('Location: ../admin/login.php');
exit();
?>
