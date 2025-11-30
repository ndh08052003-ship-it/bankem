<?php
include 'components/connect.php';

if (!isset($_COOKIE['id'])) {
    header('location:login.php');
    exit();
}
$user_id = $_COOKIE['id'];

if (isset($_POST['send_message'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $subject = filter_var($_POST['subject'], FILTER_SANITIZE_STRING);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);

    $verify_message = $conn->prepare("SELECT * FROM message WHERE user_id = ? AND email = ? AND subject = ? AND message = ?");
    $verify_message->execute([$user_id, $email, $subject, $message]);

    if ($verify_message->rowCount() > 0) {
        $warning_msg[] = 'Message already exists';
    } else {
        $insert_message = $conn->prepare("INSERT INTO message (id, user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
        $insert_message->execute([uniqid(), $user_id, $name, $email, $subject, $message]);
        $success_msg[] = 'Comment inserted successfully';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Us</title>
<link rel="stylesheet" type="text/css" href="css/user_style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Contact</h1>
        <p>We are excited to introduce our new and improved registration form! This update is designed to make your sign-up process quicker, easier, and more secure.</p>
        <span><a href="home.php">Home</a><i class="bx bx-right-arrow-alt"></i>Contact</span>
    </div>
</div>

<div class="services">
    <div class="heading">
        <h1>Our Services</h1>
        <p>Just A Few Clicks To Make The Reservation Online For Saving Your Time And Money</p>
        <img src="image/separator-img.png" alt="Separator">
    </div>
    <div class="box-container">
        <div class="box">
            <img src="image/0.png" alt="Free Shipping">
            <div>
                <h1>Free Shipping Fast</h1>
                <p>Indulge in your favorite ice cream flavors and have them delivered straight to your door without any extra cost...</p>
            </div>
        </div>
        <div class="box">
            <img src="image/1.png" alt="Money Back">
            <div>
                <h1>Money Back & Guarantee</h1>
                <p>Indulge in your favorite ice cream flavors with confidence. We offer free shipping and money-back guarantee...</p>
            </div>
        </div>
        <div class="box">
            <img src="image/2.png" alt="Online Support">
            <div>
                <h1>Online Support 24/7</h1>
                <p>With our 24/7 online support, we're here to assist you anytime, day or night...</p>
            </div>
        </div>
    </div>
</div>

<div class="form-container">
    <div class="heading">
        <h1>Drop us a Line</h1>
        <p>Just a Few Clicks To Make The Reservation Online For Saving Your Time And Money</p>
        <img src="image/separator-img.png" alt="Separator">
    </div>
    <form action="" method="post" class="register">
        <div class="input-field">
            <label>Name<sup>*</sup></label>
            <input type="text" name="name" required placeholder="Enter your Name" class="box">
        </div>

        <div class="input-field">
            <label>Email<sup>*</sup></label>
            <input type="email" name="email" required placeholder="Enter your Email" class="box">
        </div>

        <div class="input-field">
            <label>Subject<sup>*</sup></label>
            <input type="text" name="subject" required placeholder="Reason..." class="box">
        </div>

        <div class="input-field">
            <label>Comment<sup>*</sup></label>
            <textarea name="message" cols="30" rows="10" required placeholder="" class="box"></textarea>
        </div>

        <button type="submit" name="send_message" class="btn">Send Message</button>
    </form>
</div>

<div class="address">
    <div class="heading">
        <h1>Our Contact Details</h1>
        <p>Just a Few Clicks To Make The Reservation Online For Saving Your Time And Money</p>
        <img src="image/separator-img.png" alt="Separator">
    </div>

    <div class="box-container">
        <div class="box">
            <i class="bx bxs-map-alt"></i>
            <div>
                <h4>Address</h4>
                <p>Palamagoda, Rathgama, <br> Galle, Sri-lanka</p>
            </div>
        </div>
        <div class="box">
            <i class="bx bxs-phone-incoming"></i>
            <div>
                <h4>Phone Number</h4>
                <p>078-26 86 176</p>
            </div>
        </div>
        <div class="box">
            <i class="bx bxs-envelope"></i>
            <div>
                <h4>Email</h4>
                <p>navodpriyashan14@gmail.com</p>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/user_script.js"></script>
<?php include 'components/alert.php'; ?>
</body>
</html>
