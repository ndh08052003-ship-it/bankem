<?php
if (isset($_POST['add_to_cart'])) {

    if (!empty($user_id)) {

        $id = unique_id();
        $product_id = $_POST['product_id'];

        $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
        if($qty < 1) $qty = 1;

        // Kiểm tra sản phẩm đã có trong giỏ hàng
        $verify_cart = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ? AND product_id = ?");
        $verify_cart->execute([$user_id, $product_id]);

        // Kiểm tra số lượng item trong cart
        $max_cart_items = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
        $max_cart_items->execute([$user_id]);

        if($verify_cart->fetchColumn() > 0){
            $warning_msg[] = 'Sản phẩm đã có trong giỏ hàng';
        } elseif($max_cart_items->fetchColumn() >= 20){
            $warning_msg[] = 'Giỏ hàng của bạn đã đầy';
        } else {
            $select_price = $conn->prepare("SELECT price FROM products WHERE id = ? LIMIT 1");
            $select_price->execute([$product_id]);
            $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);

            if(!$fetch_price){
                $warning_msg[] = 'Sản phẩm không tồn tại';
            } else {
                try{
                    $insert_cart = $conn->prepare("INSERT INTO cart (id, user_id, product_id, price, qty) VALUES(?, ?, ?, ?, ?)");
                    $insert_cart->execute([$id, $user_id, $product_id, $fetch_price['price'], $qty]);
                    $success_msg[] = 'Sản phẩm đã được thêm vào giỏ hàng';
                }catch(PDOException $e){
                    $warning_msg[] = 'Lỗi thêm sản phẩm vào giỏ hàng';
                }
            }
        }

    } else {
        $warning_msg[] = 'Vui lòng đăng nhập trước';
    }
}
?>
