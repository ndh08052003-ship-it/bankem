<?php
include 'components/connect.php';

if (isset($_COOKIE['id'])) {
    $user_id = $_COOKIE['id'];
} else {
    $user_id = '';
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Home Page</title>
<link rel="stylesheet" type="text/css" href="css/user_style.css">
<!--font awesome cdn link-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<!----Slider Section Start----->
<div class="slider-container">
    <div class="slide">
        <div class="slideBox active">
            <div class="textBox">
                <h1>We pride ourself on <br> exceptional flavors</h1>
                <a href="menu.php" class="btn">Shop Now</a>
            </div>
            <div class="imgBox">
                <img src="image/slider.jpg" alt="slider image">
            </div>
        </div>
        <div class="slideBox">
            <div class="textBox">
                <h1>Cold trats are my kind <br> of comfort food</h1>
                <a href="menu.php" class="btn">Shop Now</a>
            </div>
            <div class="imgBox">
                <img src="image/slider0.jpg" alt="slider image">
            </div>
        </div>
    </div>
    <ul class="controls">
        <li onclick="nextSlider();" class="next"><i class="bx bx-right-arrow-alt"></i></li>
        <li onclick="prevSlider();" class="prev"><i class="bx bx-left-arrow-alt"></i></li>
    </ul>
</div>
<!----Slider Section End----->

<!-- rest of page unchanged (service, categories, etc.) -->
<!-- preserve the rest of your original content here -->
<?php include 'components/footer.php'; ?>

<!--sweetalert cdn link-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<!--custom js link-->
<script src="js/user_script.js"></script>
<?php include 'components/alert.php'; ?>
</body>
</html>