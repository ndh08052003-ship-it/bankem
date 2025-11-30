<?php
// user_header.php - header an toàn: dùng path tương đối đúng khi include từ thư mục gốc hoặc subfolder
// Ghi chú: file này không thay đổi logic PHP, chỉ kiểm tra biến trước khi dùng
if (!isset($user_id)) {
    // cố gắng lấy từ cookie nếu chưa có
    $user_id = isset($_COOKIE['id']) ? $_COOKIE['id'] : '';
}
?>
<header class="header">
    <section class="flex">
        <a href="home.php" class="logo"><img src="image/logo.png" width="130" alt="Logo"></a>

        <nav class="navbar">
            <a href="home.php">Trang chủ</a>
            <a href="about-us.php">Về chúng tôi</a>
            <a href="menu.php">Cửa hàng</a>
            <a href="order.php">Đơn hàng</a>
            <a href="contact.php">Liên hệ</a>
        </nav>

        <form action="search_product.php" method="post" class="search-form">
            <input type="text" name="search_product" placeholder="Tìm kiếm sản phẩm..." required maxlength="100">
            <button type="submit" class="bx bx-search-alt-2" id="search_product_btn" aria-label="Tìm kiếm"></button>
        </form>

        <div class="icons">
            <div class="bx bx-list-plus" id="menu-btn" role="button" aria-label="Menu"></div>
            <div class="bx bx-search-alt-2" id="search-btn" role="button" aria-label="Tìm kiếm"></div>

            <?php
            if (!empty($user_id)):
                // an toàn: bọc DB call trong try/catch (nếu file connect.php bật ERRMODE_EXCEPTION, lỗi sẽ chảy ra)
                try {
                    $count_wishlist_items = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
                    $count_wishlist_items->execute([$user_id]);
                    $total_wishlist_items = $count_wishlist_items->fetchColumn() ?: 0;

                    $count_cart_items = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
                    $count_cart_items->execute([$user_id]);
                    $total_cart_items = $count_cart_items->fetchColumn() ?: 0;
                } catch (Exception $e) {
                    $total_wishlist_items = 0;
                    $total_cart_items = 0;
                }
            ?>
                <a href="wishlist.php" title="Yêu thích"><i class="bx bx-heart"></i><sup><?= intval($total_wishlist_items); ?></sup></a>
                <a href="cart.php" title="Giỏ hàng"><i class="bx bx-cart"></i><sup><?= intval($total_cart_items); ?></sup></a>
            <?php else: ?>
                <a href="wishlist.php" title="Yêu thích"><i class="bx bx-heart"></i><sup>0</sup></a>
                <a href="cart.php" title="Giỏ hàng"><i class="bx bx-cart"></i><sup>0</sup></a>
            <?php endif; ?>

            <div class="bx bxs-user" id="user-btn" role="button" aria-label="Tài khoản"></div>
        </div>

        <div class="profile-detail">
            <?php if (!empty($user_id)):
                try {
                    $select_profile = $conn->prepare("SELECT * FROM users WHERE id = ? OR user_id = ? LIMIT 1");
                    $select_profile->execute([$user_id, $user_id]);
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $fetch_profile = false;
                }
            ?>
                <?php if($fetch_profile): ?>
                    <?php
                    $img = !empty($fetch_profile['image']) ? 'uploaded_file/' . htmlspecialchars($fetch_profile['image']) : 'image/default_user.png';
                    ?>
                    <img src="<?= $img ?>" onerror="this.src='image/default_user.png';" alt="Ảnh đại diện">
                    <h3 class="profile-name"><?= htmlspecialchars($fetch_profile['name'] ?? 'Người dùng'); ?></h3>
                    <a href="profile.php" class="btn">Xem trang cá nhân</a>
                    <a href="components/user_logout.php" onclick="return confirm('Đăng xuất khỏi trang web?');" class="btn">Đăng xuất</a>
                <?php else: ?>
                    <h3 class="profile-name">Vui lòng đăng nhập hoặc đăng ký</h3>
                    <div class="flex-btn">
                        <a href="login.php" class="btn">Đăng nhập</a>
                        <a href="register.php" class="btn">Đăng ký</a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <h3 class="profile-name">Vui lòng đăng nhập hoặc đăng ký</h3>
                <div class="flex-btn">
                    <a href="login.php" class="btn">Đăng nhập</a>
                    <a href="register.php" class="btn">Đăng ký</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</header>