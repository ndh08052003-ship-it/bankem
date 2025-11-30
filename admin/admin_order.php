<?php
include '../components/connect.php';

if (!isset($_COOKIE['seller_id'])) {
    header('location:login.php');
    exit;
}

$seller_id = $_COOKIE['seller_id'];

// Xử lý AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $response = [];

    if ($_POST['action'] === 'update') {
        $order_id = filter_var($_POST['order_id'], FILTER_SANITIZE_STRING);
        $payment_status = filter_var($_POST['payment_status'], FILTER_SANITIZE_STRING);

        $stmt = $conn->prepare("UPDATE orders SET payment_status = ? WHERE id = ?");
        $stmt->execute([$payment_status, $order_id]);

        $response = ['status' => 'success', 'message' => 'Order payment updated'];
    }

    if ($_POST['action'] === 'delete') {
        $order_id = filter_var($_POST['order_id'], FILTER_SANITIZE_STRING);

        $check = $conn->prepare("SELECT * FROM orders WHERE id = ?");
        $check->execute([$order_id]);

        if ($check->rowCount() > 0) {
            $delete = $conn->prepare("DELETE FROM orders WHERE id = ?");
            $delete->execute([$order_id]);
            $response = ['status' => 'success', 'message' => 'Order deleted'];
        } else {
            $response = ['status' => 'warning', 'message' => 'Order already deleted'];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Orders</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>
<div class="main-container">
    <?php include '../components/admin_header.php'; ?>

    <section class="order-container">
        <div class="heading">
            <h1>Total Orders Placed</h1>
            <img src="../image/separator-img.png">
        </div>

        <div class="box-container" id="order-list">
            <?php
            $select_order = $conn->prepare("SELECT * FROM orders WHERE seller_id = ?");
            $select_order->execute([$seller_id]);

            if ($select_order->rowCount() > 0) {
                while ($fetch_order = $select_order->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <div class="box" id="order-<?= $fetch_order['id']; ?>">
                        <div class="status" style="color: <?= $fetch_order['status'] == 'in progress' ? 'limegreen' : 'red'; ?>">
                            <?= htmlspecialchars($fetch_order['status']); ?>
                        </div>

                        <div class="details">
                            <p>User name: <span><?= htmlspecialchars($fetch_order['name']); ?></span></p>
                            <p>User ID: <span><?= htmlspecialchars($fetch_order['user_id']); ?></span></p>
                            <p>Placed on: <span><?= htmlspecialchars($fetch_order['date']); ?></span></p>
                            <p>User number: <span><?= htmlspecialchars($fetch_order['number']); ?></span></p>
                            <p>User email: <span><?= htmlspecialchars($fetch_order['email']); ?></span></p>
                            <p>Total price: <span><?= htmlspecialchars($fetch_order['price']); ?></span></p>
                            <p>Payment method: <span><?= htmlspecialchars($fetch_order['method']); ?></span></p>
                            <p>User address: <span><?= htmlspecialchars($fetch_order['address']); ?></span></p>
                        </div>

                        <div class="actions">
                            <select class="box payment-select" data-id="<?= $fetch_order['id']; ?>">
                                <option value="<?= $fetch_order['payment_status']; ?>" selected>
                                    <?= htmlspecialchars($fetch_order['payment_status']); ?>
                                </option>
                                <option value="pending">Pending</option>
                                <option value="order delivered">Order Delivered</option>
                            </select>

                            <div class="flex-btn">
                                <button class="btn update-btn" data-id="<?= $fetch_order['id']; ?>">Update</button>
                                <button class="btn delete-btn" data-id="<?= $fetch_order['id']; ?>">Delete</button>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="empty"><p>No orders placed!</p></div>';
            }
            ?>
        </div>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Cập nhật trạng thái thanh toán
    document.querySelectorAll('.update-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const status = document.querySelector(`.payment-select[data-id="${id}"]`).value;

            const res = await fetch('', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: new URLSearchParams({action: 'update', order_id: id, payment_status: status})
            });
            const data = await res.json();

            swal(data.message, '', data.status);
        });
    });

    // Xóa đơn hàng
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            if (!confirm('Delete this order?')) return;

            const res = await fetch('', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: new URLSearchParams({action: 'delete', order_id: id})
            });
            const data = await res.json();

            if (data.status === 'success') {
                document.getElementById(`order-${id}`).remove();
            }

            swal(data.message, '', data.status);
        });
    });
});
</script>
</body>
</html>
