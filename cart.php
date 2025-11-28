<?php
session_start();
if (!isset($_SESSION['username'])) {
    $_SESSION['alertMessage'] = "Please login to access cart!";
    header("Location: home.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2 class="mb-4">Your Shopping Cart</h2>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty!</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($cart as $fruit => $quantity): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <strong><?= htmlspecialchars($fruit); ?></strong>
                    <div>
                        <span class="me-3">Qty: <?= $quantity; ?></span>
                        <form method="POST" action="remove.php" class="d-inline">
                            <input type="hidden" name="remove" value="<?= htmlspecialchars($fruit); ?>">
                            <button class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <a href="payment.php" class="btn btn-primary mt-3">Proceed to Payment</a>
    <?php endif; ?>
</div>

</body>
</html>
