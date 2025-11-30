<?php
// Thêm sản phẩm vào wishlist
if (isset($_POST['add_to_wishlist'])) {

    if (!empty($user_id)) {

        $id = unique_id();
        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

        if ($product_id <= 0) {
            $warning_msg[] = 'Sản phẩm không hợp lệ';
        } else {

            // Kiểm tra sản phẩm đã có trong wishlist
            $verify_wishlist = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ? AND product_id = ?");
            $verify_wishlist->execute([$user_id, $product_id]);

            // Kiểm tra sản phẩm đã có trong cart
            $cart_num = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ? AND product_id = ?");
            $cart_num->execute([$user_id, $product_id]);

            if ($verify_wishlist->fetchColumn() > 0) {
                $warning_msg[] = 'Sản phẩm đã có trong wishlist';
            } elseif ($cart_num->fetchColumn() > 0) {
                $warning_msg[] = 'Sản phẩm đã có trong giỏ hàng';
            } else {
                // Lấy giá sản phẩm
                $select_price = $conn->prepare("SELECT price FROM products WHERE id = ? LIMIT 1");
                $select_price->execute([$product_id]);
                $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);

                if (!$fetch_price) {
                    $warning_msg[] = 'Sản phẩm không tồn tại';
                } else {
                    try {
                        $insert_wishlist = $conn->prepare("INSERT INTO wishlist (id, user_id, product_id, price) VALUES (?, ?, ?, ?)");
                        $insert_wishlist->execute([$id, $user_id, $product_id, $fetch_price['price']]);
                        $success_msg[] = 'Sản phẩm đã được thêm vào wishlist';
                    } catch(PDOException $e) {
                        $warning_msg[] = 'Lỗi thêm sản phẩm vào wishlist';
                    }
                }
            }
        }

    } else {
        $warning_msg[] = 'Vui lòng đăng nhập trước';
    }
}
?>
