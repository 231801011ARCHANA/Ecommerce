<?php
session_start();
if (!isset($_SESSION['username'])) {
    $_SESSION['alertMessage'] = "Please login to access payment!";
    header("Location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .payment-option {
            border: 2px solid #ccc;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-option:hover, .payment-option.active {
            border-color: #198754;
            background-color: #e6f4ea;
        }

        input[type="radio"] {
            display: none;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Choose Payment Method</h2>
    
    <form method="POST" action="order_success.php" id="paymentForm">
        <div class="row g-3">
            <!-- GPay Option -->
            <div class="col-md-4">
                <label class="payment-option text-center d-block" id="gpayOption">
                    <input type="radio" name="payment_mode" value="GPay" required>
                    <img src="gpay.png" width="50" alt="GPay" class="mb-2">
                    <h6>Google Pay</h6>
                </label>
            </div>

            <!-- COD Option -->
            <div class="col-md-4">
                <label class="payment-option text-center d-block" id="codOption">
                    <input type="radio" name="payment_mode" value="Cash on Delivery">
                    <img src="cash.png" width="50" alt="COD" class="mb-2">
                    <h6>Cash on Delivery</h6>
                </label>
            </div>

            <!-- Credit Card Option -->
            <div class="col-md-4">
                <label class="payment-option text-center d-block" id="cardOption">
                    <input type="radio" name="payment_mode" value="Credit Card">
                    <img src="card.png" width="50" alt="Card" class="mb-2">
                    <h6>Credit / Debit Card</h6>
                </label>
            </div>
        </div>

        <!-- Credit Card Fields (Hidden unless selected) -->
        <div id="cardDetails" class="mt-4" style="display: none;">
            <h5>Enter Card Details</h5>
            <div class="mb-3">
                <label class="form-label">Cardholder Name</label>
                <input type="text" class="form-control" name="card_name">
            </div>
            <div class="mb-3">
                <label class="form-label">Card Number</label>
                <input type="text" class="form-control" name="card_number" maxlength="16">
            </div>
            <div class="mb-3">
                <label class="form-label">CVV</label>
                <input type="text" class="form-control" name="cvv" maxlength="3">
            </div>
        </div>

        <button type="submit" class="btn btn-success mt-3">Confirm Payment</button>
    </form>
</div>

<script>
    const cardOption = document.getElementById('cardOption');
    const cardDetails = document.getElementById('cardDetails');

    const paymentOptions = document.querySelectorAll('.payment-option');
    paymentOptions.forEach(option => {
        option.addEventListener('click', () => {
            paymentOptions.forEach(o => o.classList.remove('active'));
            option.classList.add('active');

            const selectedInput = option.querySelector('input[type="radio"]');
            selectedInput.checked = true;

            if (selectedInput.value === "Credit Card") {
                cardDetails.style.display = 'block';
            } else {
                cardDetails.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>
