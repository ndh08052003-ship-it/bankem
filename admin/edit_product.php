<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    header('location:login.php');
    exit();
}

$success_msg = [];
$warning_msg = [];

if (isset($_POST['update'])) {
    $product_id = filter_var($_POST['product_id'], FILTER_SANITIZE_STRING);
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_NUMBER_INT);
    $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);

    $update_product = $conn->prepare("UPDATE products SET name=?, price=?, product_detail=?, stock=?, status=? WHERE id=?");
    $update_product->execute([$name, $price, $description, $stock, $status, $product_id]);
    $success_msg[] = 'Product updated successfully.';

    $old_image = $_POST['old_image'];
    $image = $_FILES['image']['name'] ?? '';
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'] ?? 0;
    $image_tmp_name = $_FILES['image']['tmp_name'] ?? '';
    $image_folder = '../uploaded_file/' . $image;

    if (!empty($image)) {
        $select_image = $conn->prepare("SELECT * FROM products WHERE image = ? AND seller_id = ?");
        $select_image->execute([$image, $seller_id]);

        if ($image_size > 2000000) {
            $warning_msg[] = 'Image size exceeds 2MB.';
        } elseif ($select_image->rowCount() > 0) {
            $warning_msg[] = 'Image name already exists. Please rename it.';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
            $update_image = $conn->prepare("UPDATE products SET image=? WHERE id=?");
            $update_image->execute([$image, $product_id]);
            if ($old_image && $old_image != $image) {
                @unlink('../uploaded_file/' . $old_image);
            }
            $success_msg[] = 'Image updated successfully.';
        }
    }
}

if (isset($_POST['delete_image'])) {
    $product_id = filter_var($_POST['product_id'], FILTER_SANITIZE_STRING);

    $stmt = $conn->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$product_id]);
    $img = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($img && $img['image']) {
        @unlink('../uploaded_file/' . $img['image']);
    }

    $unset_image = $conn->prepare("UPDATE products SET image='' WHERE id=?");
    $unset_image->execute([$product_id]);
    $success_msg[] = 'Image deleted successfully.';
}

if (isset($_POST['delete_product'])) {
    $product_id = filter_var($_POST['product_id'], FILTER_SANITIZE_STRING);

    $stmt = $conn->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$product_id]);
    $img = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($img && $img['image']) {
        @unlink('../uploaded_file/' . $img['image']);
    }

    $delete_product = $conn->prepare("DELETE FROM products WHERE id=?");
    $delete_product->execute([$product_id]);
    header('location:view_product.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>
<div class="main-container">
    <?php include '../components/admin_header.php'; ?>
    <section class="post-editor">
        <div class="heading">
            <h1>Edit Product</h1>
            <img src="../image/separator-img.png">
        </div>

        <div class="box-container">
            <?php
            $product_id = $_GET['id'] ?? '';
            $select_products = $conn->prepare("SELECT * FROM products WHERE id=? AND seller_id=?");
            $select_products->execute([$product_id, $seller_id]);

            if ($select_products->rowCount() > 0) {
                $fetch_product = $select_products->fetch(PDO::FETCH_ASSOC);
            ?>
            <div class="form-container">
                <form action="" method="post" enctype="multipart/form-data" class="register">
                    <input type="hidden" name="old_image" value="<?= htmlspecialchars($fetch_product['image']); ?>">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($fetch_product['id']); ?>">

                    <div class="input-field">
                        <p>Product status<span>*</span></p>
                        <select name="status" class="box">
                            <option value="<?= htmlspecialchars($fetch_product['status']); ?>" selected><?= htmlspecialchars($fetch_product['status']); ?></option>
                            <option value="active">active</option>
                            <option value="deactive">deactive</option>
                        </select>
                    </div>

                    <div class="input-field">
                        <p>Product Name<span>*</span></p>
                        <input type="text" name="name" value="<?= htmlspecialchars($fetch_product['name']); ?>" class="box">
                    </div>

                    <div class="input-field">
                        <p>Product Price<span>*</span></p>
                        <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($fetch_product['price']); ?>" class="box">
                    </div>

                    <div class="input-field">
                        <p>Product Description<span>*</span></p>
                        <textarea name="description" class="box"><?= htmlspecialchars($fetch_product['product_detail']); ?></textarea>
                    </div>

                    <div class="input-field">
                        <p>Product Stock<span>*</span></p>
                        <input type="number" name="stock" value="<?= htmlspecialchars($fetch_product['stock']); ?>" class="box" min="0">
                    </div>

                    <div class="input-field">
                        <p>Product Image<span>*</span></p>
                        <input type="file" name="image" accept="image/*" class="box">
                        <?php if ($fetch_product['image']): ?>
                            <img src="../uploaded_file/<?= htmlspecialchars($fetch_product['image']); ?>" class="image">
                            <div class="flex-btn">
                                <input type="submit" name="delete_image" class="btn" value="Delete Image">
                                <a href="view_product.php" class="btn" style="width:49%; text-align:center;">Go back</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="flex-btn">
                        <input type="submit" name="update" value="Update Product" class="btn">
                        <input type="submit" name="delete_product" value="Delete Product" class="btn">
                    </div>
                </form>
            </div>
            <?php
            } else {
                echo '<div class="empty"><p>No product found!</p></div>';
            }
            ?>
        </div>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../js/admin_script.js"></script>
<?php include '../components/alert.php'; ?>

<?php
foreach ($warning_msg as $msg) {
    echo '<script>swal("Warning", "'.$msg.'", "warning");</script>';
}
foreach ($success_msg as $msg) {
    echo '<script>swal("Success", "'.$msg.'", "success");</script>';
}
?>
</body>
</html>
