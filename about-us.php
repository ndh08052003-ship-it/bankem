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
<title>About-us Page</title>
<link rel="stylesheet" type="text/css" href="css/user_style.css">
<!--font awesome cdn link-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>About Us</h1>
        <p>
           Welcome to our ice cream shop, where passion and creativity meet to bring you the finest frozen delights. Founded on the belief that ice cream should be a joyous experience, we take pride in crafting each flavor with care and dedication. Our journey began with a simple dream: to create a place where families and friends can gather, indulge, and create sweet memories together.

           We use only the freshest, locally-sourced ingredients, ensuring that every scoop is a burst of genuine, delightful flavor. From timeless classics to innovative new combinations, our menu is designed to please every palate. Our team is dedicated to providing a warm, welcoming atmosphere where everyone feels at home.

           At our core, we believe in community, quality, and happiness. We strive to make every visit to our shop a special occasion, filled with smiles and satisfaction. Thank you for being a part of our story. We look forward to serving you and making your day a little sweeter.</p>

           <span> <a href="home.php">Home</a><i class="bx bx-right-arrow-alt"></i>About Us</span>
    </div>
</div>

<!-- rest of page unchanged -->
<?php include 'components/footer.php'; ?>

<!--sweetalert cdn link-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<!--custom js link-->
<script src="js/user_script.js"></script>
<?php include 'components/alert.php'; ?>
</body>
</html>