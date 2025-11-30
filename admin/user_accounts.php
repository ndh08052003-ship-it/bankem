<?php
include '../components/connect.php';

// Kiểm tra đăng nhập admin
if(isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
    // Có thể check trong DB để chắc chắn seller_id hợp lệ
    $check_admin = $conn->prepare("SELECT * FROM sellers WHERE id = ?");
    $check_admin->execute([$seller_id]);
    if($check_admin->rowCount() == 0){
        header('Location: login.php');
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}

// Lấy danh sách users
$select_users = $conn->prepare("SELECT id, name, email, image FROM users ORDER BY id DESC");
$select_users->execute();
$users = $select_users->fetchAll(PDO::FETCH_ASSOC);

// Message alert
if(!isset($message)) $message = [];

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý User</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<div class="main-container">
    <?php include '../components/admin_header.php'; ?>

    <section class="user-container">
        <div class="heading">
            <h1>Danh sách User</h1>
            <img src="../image/separator-img.png" alt="separator">
        </div>

        <div class="box-container">
            <?php if(!empty($users)): ?>
                <?php foreach($users as $user): ?>
                    <div class="box">
                        <img src="../uploaded_file/<?= htmlspecialchars($user['image']); ?>" 
                             alt="User Image" 
                             onerror="this.src='../uploaded_file/default.png';">
                        <p>ID: <span><?= htmlspecialchars($user['id']); ?></span></p>
                        <p>Tên: <span><?= htmlspecialchars($user['name']); ?></span></p>
                        <p>Email: <span><?= htmlspecialchars($user['email']); ?></span></p>
                        <div class="actions">
                            <button class="edit-btn" onclick="window.location.href='edit_user.php?id=<?= $user['id']; ?>'">
                                <i class="fas fa-edit"></i> Sửa
                            </button>
                            <button class="delete-btn" onclick="confirmDelete('<?= $user['id']; ?>')">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty">
                    <p>Chưa có user nào đăng ký!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<!-- SweetAlert -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../js/admin_script.js"></script>

<script>
function confirmDelete(id){
    swal({
        title: "Bạn có chắc chắn muốn xóa?",
        text: "User sẽ bị xóa vĩnh viễn!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if(willDelete){
            window.location.href = 'delete_user.php?id=' + id;
        }
    });
}

// Hiển thị message từ PHP
<?php foreach($message as $msg): ?>
    swal(<?= json_encode($msg) ?>);
<?php endforeach; ?>
</script>

</body>
</html>
