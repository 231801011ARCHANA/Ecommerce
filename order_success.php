<?php
session_start();

// Optional: You can check again if user is logged in or cart is not empty
if (!isset($_SESSION['username'])) {
    header("Location: home.php");
    exit;
}

// Clear the cart after successful order
$_SESSION['cart'] = [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .success-icon {
            font-size: 60px;
            color: #28a745;
        }
    </style>
</head>
<body>

<div class="container text-center mt-5">
    <div class="success-icon mb-3">✅</div>
    <h2 class="mb-3">Thank you, <?= htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>Your order has been successfully placed.</p>

    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-outline-primary">Back to Home</a>
        <a href="fruits.php" class="btn btn-outline-success">Shop More</a>
    </div>
</div>

</body>
</html>
