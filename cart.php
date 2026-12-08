<?php
require_once "config/functions.php";
$cart = getCartDetails($pdo);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GoodOne | Cart</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <a href="index.php" class="cart-logo">
        <img src="images/logo.png" alt="GoodOne">
    </a>

    <main class="cart-page">
        <section class="cart-card">
            <small>GOODONE SHOPPING CART</small>
            <h1>YOUR CART</h1>

            <?php if (!$cart["items"]): ?>

                <p>Your cart is empty.</p>
                <a class="checkout-btn" href="product.php">SHOP PRODUCTS</a>

            <?php else: ?>

                <?php foreach ($cart["items"] as $item): ?>

                    <div class="cart-item">

                        <div class="cart-product">
                            <img src="<?= h($item["image"]) ?>" alt="<?= h($item["name"]) ?>">

                            <div>
                                <h3><?= h($item["name"]) ?></h3>
                                <p><?= h($item["description"]) ?></p>
                                <strong>₹<?= number_format((float)$item["price"], 2) ?></strong>
                            </div>
                        </div>

                        <div class="cart-controls">

                            <form action="update_cart.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                <input type="hidden" name="product_id" value="<?= (int)$item["id"] ?>">
                                <button type="submit" name="action" value="decrease">−</button>
                            </form>

                            <span><?= (int)$item["quantity"] ?></span>

                            <form action="update_cart.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                <input type="hidden" name="product_id" value="<?= (int)$item["id"] ?>">
                                <button type="submit" name="action" value="increase">+</button>
                            </form>

                        </div>

                        <div class="cart-price">
                            ₹<?= number_format((float)$item["line_total"], 2) ?>
                        </div>

                        <form action="update_cart.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                            <input type="hidden" name="product_id" value="<?= (int)$item["id"] ?>">
                            <button type="submit" name="action" value="remove">Remove</button>
                        </form>

                    </div>

                <?php endforeach; ?>

                <div class="cart-summary">

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>₹<?= number_format($cart["subtotal"], 2) ?></span>
                    </div>

                    <div class="summary-row">
                        <span>Delivery</span>
                        <span class="free">FREE</span>
                    </div>

                    <div class="summary-total">
                        <span>TOTAL</span>
                        <span>₹<?= number_format($cart["total"], 2) ?></span>
                    </div>

                    <div class="cart-buttons">
                        <a href="product.php" class="continue-btn">← CONTINUE SHOPPING</a>
                        <a href="checkout.php" class="checkout-btn">CHECKOUT →</a>
                    </div>

                </div>

            <?php endif; ?>

        </section>
    </main>

    <footer>
        <p>© 2026 GOODONE. ALL RIGHTS RESERVED.</p>
    </footer>

</body>

</html>