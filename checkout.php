<?php
require_once "config/functions.php";

$cart = getCartDetails($pdo);

if (!$cart["items"]) {
    header("Location: cart.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GoodOne | Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav>
        <div class="logo">
            <a href="index.php">
                <img src="images/logo.png" alt="GoodOne">
            </a>
        </div>

        <div class="links">
            <a href="index.php">HOME</a>
            <a href="product.php">PRODUCT</a>
            <a href="cart.php">CART</a>
        </div>
    </nav>

    <section class="checkout">

        <div class="checkout-form">
            <small>DELIVERY INFORMATION</small>
            <h2>YOUR DETAILS</h2>

            <form action="place_order.php" method="post">

                <input type="hidden" name="csrf_token"
                    value="<?= h(csrfToken()) ?>">

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name"
                        placeholder="Enter your full name"
                        required maxlength="120">
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email"
                        placeholder="Enter your email"
                        required maxlength="160">
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input
                        type="tel"
                        name="phone"
                        placeholder="Enter 10-digit mobile number"
                        inputmode="numeric"
                        pattern="[0-9]{10}"
                        maxlength="10"
                        required>
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city"
                        placeholder="Enter your city"
                        required maxlength="100">
                </div>

                <div class="form-group full">
                    <label>Delivery Address</label>
                    <textarea name="address"
                        placeholder="Enter your complete address"
                        required></textarea>
                </div>

                <div class="form-group">
                    <label>PIN Code</label>
                    <input
                        type="text"
                        name="pin"
                        placeholder="Enter 6-digit PIN code"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        maxlength="6"
                        required>
                </div>

                <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment" required>
                        <option value="cod">Cash on Delivery</option>
                    </select>
                </div>

                <button type="submit" class="btn">
                    PLACE ORDER →
                </button>

            </form>
        </div>

        <div class="order-summary">
            <small>ORDER SUMMARY</small>
            <h2>YOUR ORDER</h2>

            <?php foreach ($cart["items"] as $item): ?>
                <div class="order-item">
                    <span>
                        <?= h($item["name"]) ?> ×
                        <?= (int)$item["quantity"] ?>
                    </span>

                    <span>
                        ₹<?= number_format((float)$item["line_total"], 2) ?>
                    </span>
                </div>
            <?php endforeach; ?>

            <div class="order-total">

                <div class="order-row">
                    <span>Subtotal</span>
                    <span>₹<?= number_format($cart["subtotal"], 2) ?></span>
                </div>

                <div class="order-row">
                    <span>Delivery</span>
                    <span>FREE</span>
                </div>

                <div class="order-row total">
                    <span>TOTAL</span>
                    <span>₹<?= number_format($cart["total"], 2) ?></span>
                </div>

            </div>

            <a href="cart.php" class="back-cart">
                ← BACK TO CART
            </a>
        </div>

    </section>

</body>

</html>