<div class="products">
    <div class="box-container">
        <?php
        $select_products = $conn->prepare("SELECT * FROM products WHERE status = ? LIMIT 6");
        $select_products->execute(['active']);

        if ($select_products->rowCount() > 0) {
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
                $in_stock = $fetch_products['stock'] > 0;
        ?>
        <form action="" method="post" class="box">
            <img src="uploaded_file/<?= htmlspecialchars($fetch_products['image']); ?>" class="image"
                 onerror="this.src='image/default.png';">

            <?php if($fetch_products['stock'] > 9){ ?>
                <span class="stock in-stock">In Stock</span>
            <?php } elseif($fetch_products['stock'] == 0){ ?>
                <span class="stock out-of-stock">Out of Stock</span>
            <?php } else { ?> 
                <span class="stock low-stock">Hurry, only <?= htmlspecialchars($fetch_products['stock']); ?> left</span>
            <?php } ?>

            <div class="content">
                <img src="image/shape-19.png" class="shap">

                <div class="button">
                    <div><h3 class="name"><?= htmlspecialchars($fetch_products['name']); ?></h3></div>
                    <div>
                        <button type="submit" name="add_to_cart" <?= !$in_stock ? 'disabled' : '' ?>><i class="bx bx-cart"></i></button>
                        <button type="submit" name="add_to_wishlist" <?= !$in_stock ? 'disabled' : '' ?>><i class="bx bx-heart"></i></button>
                        <a href="view_page.php?pid=<?= htmlspecialchars($fetch_products['id']); ?>" class="bx bx-show"></a>
                    </div>
                </div>

                <p class="price">Price <?= htmlspecialchars($fetch_products['price']); ?></p>
                <input type="hidden" name="product_id" value="<?= htmlspecialchars($fetch_products['id']); ?>">
                
                <div class="flex-btn">
                    <a href="checkout.php?get_id=<?= htmlspecialchars($fetch_products['id']); ?>" class="btn <?= !$in_stock ? 'disabled' : '' ?>">Buy</a>
                    <input type="number" name="qty" required min="1" max="99" value="1" class="qty box" <?= !$in_stock ? 'disabled' : '' ?>>
                </div>
            </div>
        </form>
        <?php
            }
        } else {
            echo '<div class="empty"><p>No products added yet!</p></div>';
        }
        ?>
    </div>
</div>
