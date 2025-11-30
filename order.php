<?php
include 'components/connect.php';

if (isset($_COOKIE['id'])) {
    $user_id = $_COOKIE['id'];
} else {
    header('location:login.php');    
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Orders</title>
<link rel="stylesheet" type="text/css" href="css/user_style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>My Orders</h1>
        <span><a href="home.php">Home</a><i class="bx bx-right-arrow-alt"></i>My Orders</span>
    </div>
</div>

<div class="orders">
    <div class="heading">
        <h1>My Orders</h1>
        <img src="image/separator-img.png" alt="Separator">
    </div>

    <div class="box-container">
        <?php
        $stmt = $conn->prepare("
            SELECT o.*, p.name AS product_name, p.price AS product_price, p.image AS product_image
            FROM orders o
            JOIN products p ON o.product_id = p.id
            WHERE o.user_id = ?
            ORDER BY o.date DESC
        ");
        $stmt->execute([$user_id]);

        if ($stmt->rowCount() > 0) {
            while ($order = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $status_color = match($order['status']) {
                    'delivered' => 'green',
                    'cancled'   => 'red',
                    default     => 'orange',
                };
        ?>
        <div class="box" <?= $order['status'] == 'cancled' ? 'style="border:2px solid red"' : '' ?>>
            <a href="view_order.php?get_id=<?= (int)$order['id'] ?>">
                <img src="uploaded_file/<?= htmlspecialchars($order['product_image']) ?>" class="image">
                <p class="date"><i class="bx bxs-calendar-alt"></i><?= htmlspecialchars($order['date']) ?></p>
                <div class="content">
                    <img src="image/shape-19.png" class="shape">
                    <div class="row">
                        <h3 class="name"><?= htmlspecialchars($order['product_name']) ?></h3>
                        <p class="price">Price: Rs<?= number_format($order['product_price'], 2) ?></p>
                        <p class="status" style="color:<?= $status_color ?>"><?= htmlspecialchars($order['status']) ?></p>
                    </div>
                </div>
            </a>
        </div>
        <?php
            }
        } else {
            echo '<p class="empty">No orders placed yet</p>';
        }
        ?>
    </div>
</div>

<?php include 'components/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/user_script.js"></script>
<?php include 'components/alert.php'; ?>

</body>
</html>
