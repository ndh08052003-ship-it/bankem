<?php
include '../components/connect.php';

// Kiểm tra đăng nhập
if (!isset($_COOKIE['seller_id'])) {
    header('location:login.php');
    exit;
}
$seller_id = $_COOKIE['seller_id'];

// Mảng lưu thông báo
$success_msg = [];
$warning_msg = [];

// Xử lý thêm sản phẩm
if (isset($_POST['publish']) || isset($_POST['draft'])) {

    // Hàm unique_id() đã có trong connect.php, dùng lại
    $id = unique_id();
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    // Fix: form field name 'description' (was 'decription')
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_NUMBER_INT);
    $status = isset($_POST['publish']) ? 'active' : 'deactive';

    // Xử lý hình ảnh
    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_file/' . $image;

        $select_image = $conn->prepare("SELECT * FROM products WHERE image = ? AND seller_id = ?");
        $select_image->execute([$image, $seller_id]);

        if ($select_image->rowCount() > 0) {
            $warning_msg[] = 'Image name already exists. Please rename it.';
        } elseif ($image_size > 2000000) {
            $warning_msg[] = 'Image size exceeds 2MB.';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
        }
    } else {
        $image = '';
    }

    // Chèn sản phẩm
    if (empty($warning_msg)) {
        $insert_product = $conn->prepare("INSERT INTO products (id, seller_id, name, price, image, stock, product_detail, status) VALUES (?,?,?,?,?,?,?,?)");
        $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
        $success_msg[] = $status === 'active' ? 'Product added successfully.' : 'Product saved as draft.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add Products</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<div class="main-container">
    <?php include '../components/admin_header.php'; ?>

    <section class="post-editor">
        <div class="heading">
            <h1>Add Products</h1>
            <img src="../image/separator-img.png" alt="">
        </div>

        <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" class="register">
                <div class="input-field">
                    <p>Product Name<span>*</span></p>
                    <input type="text" name="name" maxlength="100" required placeholder="Add product name" class="box">
                </div>
                <div class="input-field">
                    <p>Product Price<span>*</span></p>
                    <input type="number" name="price" step="0.01" required placeholder="Add product price" class="box">
                </div>
                <div class="input-field">
                    <p>Product Details<span>*</span></p>
                    <!-- Fix: name attribute corrected to 'description' -->
                    <textarea name="description" maxlength="1000" required placeholder="Add product details" class="box"></textarea>
                </div>
                <div class="input-field">
                    <p>Product Stock<span>*</span></p>
                    <input type="number" name="stock" min="0" required placeholder="Add stock quantity" class="box">
                </div>
                <div class="input-field">
                    <p>Product Image<span>*</span></p>
                    <input type="file" name="image" accept="image/*" required class="box">
                </div>
                <div class="flex-btn">
                    <input type="submit" name="publish" value="Add Product" class="btn">
                    <input type="submit" name="draft" value="Save as Draft" class="btn">
                </div>
            </form>
        </div>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../js/admin_script.js"></script>
<?php include '../components/alert.php'; ?>

<?php
foreach ($warning_msg as $msg) {
    echo '<script>swal("Warning", "'.htmlspecialchars($msg, ENT_QUOTES).'", "warning");</script>';
}
foreach ($success_msg as $msg) {
    echo '<script>swal("Success", "'.htmlspecialchars($msg, ENT_QUOTES).'", "success");</script>';
}
?>
</body>
</html>