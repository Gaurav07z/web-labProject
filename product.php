<?php
require_once "config/functions.php";
$products = getProducts($pdo);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GoodOne | Products</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <!-- NAVBAR -->
    <nav>
      <div class="links">
        <a href="index.php">HOME</a>
        <a href="product.php">PRODUCT</a>
        <a href="headphones.php">HEADPHONES</a>
        <a href="wireless.php">WIRELESS</a>
        <a href="offers.php">OFFERS</a>
        <a href="about.php">ABOUT</a>
        <a href="contact.php">CONTACT</a>
        <a href="cart.php">CART</a>
      </div>
      <a href="index.php" class="logo"><img src="./images/logo.png" alt="GoodOne" /></a>
    </nav>

    <!-- PAGE TITLE -->
    <section class="page-title">
      <small>GOODONE COLLECTION</small>
      <h1>FIND YOUR<br />SOUND.</h1>
      <p>Explore the GoodOne collection and find headphones designed for your everyday listening experience.</p>
      <br />
      <a href="offers.php" class="btn">VIEW OFFERS →</a>
    </section>

    <div class="product-video">
      <video autoplay muted loop playsinline preload="auto">
        <source src="./images/productVideo.mp4" type="video/mp4" />
      </video>
    </div>

    <!-- PRODUCTS ARE LOADED FROM MYSQL -->
    <section class="product-list">
      <?php if (!$products): ?>
        <p>No products are available right now.</p>
      <?php else: ?>
        <?php foreach ($products as $index => $product): ?>
          <div class="product <?= $index % 2 === 1 ? 'reverse' : '' ?>">
            <div class="product-image">
              <img src="<?= h($product['image']) ?>" alt="<?= h($product['name']) ?>" />
            </div>
            <div class="product-info">
              <small>GOODONE COLLECTION</small>
              <h2><?= h(strtoupper($product['name'])) ?></h2>
              <p><?= h($product['description']) ?></p>
              <h3>₹<?= number_format((float)$product['price'], 2) ?></h3>
              <form action="add_to_cart.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>" />
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>" />
                <input type="hidden" name="quantity" value="1" />
                <button type="submit" class="product-btn">BUY NOW →</button>
              </form>
              <br /><br />
              <a href="specifications.php" class="product-btn">VIEW SPECS →</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <!-- PRODUCT LINKS -->
    <section class="about-bottom">
      <div><small>GOODONE COLLECTION</small><h2>CHOOSE<br />YOUR<br />SOUND.</h2></div>
      <div>
        <a href="comparison.php" class="product-btn">COMPARE PRODUCTS →</a><br /><br />
        <a href="reviews.php" class="product-btn">READ REVIEWS →</a><br /><br />
        <a href="offers.php" class="product-btn">VIEW OFFERS →</a><br /><br />
        <a href="cart.php" class="product-btn">VIEW CART →</a>
      </div>
    </section>

    <!-- FOOTER -->
    <footer>
      <a href="index.php" class="footer-logo"><img src="./images/logo.png" alt="GoodOne" /></a>
      <div>
        <a href="index.php">HOME</a><a href="product.php">PRODUCT</a><a href="headphones.php">HEADPHONES</a>
        <a href="wireless.php">WIRELESS</a><a href="specifications.php">SPECS</a><a href="comparison.php">COMPARE</a>
        <a href="reviews.php">REVIEWS</a><a href="features.php">FEATURES</a><a href="offers.php">OFFERS</a>
        <a href="about.php">ABOUT</a><a href="contact.php">CONTACT</a><a href="support.php">SUPPORT</a>
      </div>
      <p>© 2026 GOODONE. ALL RIGHTS RESERVED.</p>
    </footer>
  </body>
</html>
