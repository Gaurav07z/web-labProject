<?php require_once "config/functions.php"; $products = getProducts($pdo); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>GoodOne | Products</title><link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
<div class="links">
<a href="index.php">HOME</a><a href="product.php">PRODUCT</a><a href="headphones.php">HEADPHONES</a>
<a href="wireless.php">WIRELESS</a><a href="offers.php">OFFERS</a><a href="about.php">ABOUT</a><a href="contact.php">CONTACT</a>
</div><a href="index.php" class="logo"><img src="images/logo.png" alt="GoodOne"></a>
</nav>
<section class="page-title"><small>GOODONE COLLECTION</small><h1>FIND YOUR<br>SOUND.</h1>
<p>Explore the GoodOne collection and find headphones designed for everyday listening.</p></section>
<section class="product-list">
<?php foreach ($products as $product): ?>
<div class="product">
<div class="product-image"><img src="<?= h($product["image"]) ?>" alt="<?= h($product["name"]) ?>"></div>
<div class="product-info"><small>GOODONE COLLECTION</small><h2><?= h(strtoupper($product["name"])) ?></h2>
<p><?= h($product["description"]) ?></p><h3>₹<?= number_format((float)$product["price"], 2) ?></h3>
<form action="add_to_cart.php" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"><input type="hidden" name="product_id" value="<?= (int)$product["id"] ?>"><button class="product-btn" type="submit">ADD TO CART →</button></form>
</div></div>
<?php endforeach; ?>
</section>
<footer><a href="index.php" class="footer-logo"><img src="images/logo.png" alt="GoodOne"></a><p>© 2026 GOODONE. ALL RIGHTS RESERVED.</p></footer>
</body></html>
