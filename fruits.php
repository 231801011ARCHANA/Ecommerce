<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $fruit = $_POST['fruit'] ?? '';

    if ($action === 'add' && $fruit) {
        if (isset($_SESSION['cart'][$fruit])) {
            $_SESSION['cart'][$fruit]++;
        } else {
            $_SESSION['cart'][$fruit] = 1;
        }
    } elseif ($action === 'remove' && $fruit) {
        if (isset($_SESSION['cart'][$fruit])) {
            $_SESSION['cart'][$fruit]--;
            if ($_SESSION['cart'][$fruit] <= 0) {
                unset($_SESSION['cart'][$fruit]);
            }
        }
    }

    header("Location: fruits.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fruits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 120px;
            width: 100%;
            object-fit: contain;
            padding: 10px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<div class="container mt-4 mb-5">
    <h2 class="text-center mb-4">Buy Fresh Fruits</h2>
    <div class="row">

    <?php
    $fruits = [
        ["name" => "Apple", "price" => 30],
        ["name" => "Banana", "price" => 10],
        ["name" => "Orange", "price" => 20],
        ["name" => "Mango", "price" => 50],
        ["name" => "Pineapple", "price" => 40],
        ["name" => "Strawberry", "price" => 60],
        ["name" => "Watermelon", "price" => 35],
        ["name" => "Papaya", "price" => 25],
        ["name" => "Guava", "price" => 20],
        ["name" => "Kiwi", "price" => 55],
        ["name" => "Grapes", "price" => 45],
        ["name" => "Pear", "price" => 30],
        ["name" => "Cherry", "price" => 70],
        ["name" => "Plum", "price" => 30],
        ["name" => "Dragonfruit", "price" => 80]
    ];

    foreach ($fruits as $fruit):
        $name = $fruit['name'];
        $inCart = isset($_SESSION['cart'][$name]);
        $quantity = $inCart ? $_SESSION['cart'][$name] : 0;
    ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= strtolower($name); ?>.png" class="card-img-top" alt="<?= $name; ?>">
                <div class="card-body text-center">
                    <h5 class="card-title"><?= $name; ?></h5>
                    <p class="card-text">Price: ₹<?= $fruit['price']; ?></p>

                    <form method="POST" class="d-inline">
                        <input type="hidden" name="fruit" value="<?= $name; ?>">
                        <input type="hidden" name="action" value="add">
                        <button type="submit" class="btn btn-success btn-sm text-bg-light">➕</button>
                    </form>

                    <span class="mx-2"><?= $quantity ?> in cart</span>

                    <?php if ($inCart): ?>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="fruit" value="<?= $name; ?>">
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" class="btn btn-danger btn-sm">❌</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
</div>

<?php if (!empty($_SESSION['cart'])): ?>
    <div class="fixed-bottom bg-light border-top shadow p-3 d-flex justify-content-between align-items-center">
        <?php $totalItems = array_sum($_SESSION['cart']); ?>
        <div class="d-flex align-items-center">
            <img src="cart.png" width="30" class="me-2" alt="Cart">
            <strong><?= $totalItems; ?> item(s) in cart</strong>
        </div>
        <a href="cart.php" class="btn btn-primary">Go to Cart</a>
    </div>
<?php endif; ?>

</body>
</html>
