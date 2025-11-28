<?php
session_start();

if (isset($_POST['remove'])) {
    $item = $_POST['remove'];

    if (isset($_SESSION['cart'][$item])) {
        unset($_SESSION['cart'][$item]);
    }
}

header("Location: cart.php");
exit;
