<?php
include 'connect.php';

setcookie('id', '', time() - 3600, '/');
header('location: ../home.php');
exit();
?>