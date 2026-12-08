<?php require_once "config/functions.php"; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GoodOne | Offers</title>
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
      </div>
      <a href="index.php" class="logo">
        <img src="./images/logo.png" alt="GoodOne" />
      </a>
    </nav>
    <!-- PAGE HEADER -->
    <section class="page-title">
      <small>GOODONE SPECIAL OFFERS</small>
      <h1>
        BETTER<br />
        SOUND.<br />
        BETTER VALUE.
      </h1>
      <p>
        Explore GoodOne headphones and find the right product at the right
        price.
      </p>
      <br />
      <a href="product.php" class="btn"> SHOP NOW → </a>
    </section>
    <!-- OFFERS TABLE -->
    <section class="product-list">
      <small>GOODONE PRICING</small>
      <h2>AVAILABLE OFFERS</h2>
      <div class="table-container">
        <table>
          <tr>
            <th>Product</th>
            <th>Original Price</th>
            <th>Offer Price</th>
            <th>Discount</th>
            <th>Action</th>
          </tr>
          <tr>
            <td>GoodOne Pro</td>
            <td>₹9,999</td>
            <td>₹7,999</td>
            <td>20%</td>
            <td>
              <form action="add_to_cart.php" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"><input type="hidden" name="product_id" value="1"><button type="submit" class="product-btn">BUY NOW</button></form>
            </td>
          </tr>
          <tr>
            <td>GoodOne Air</td>
            <td>₹7,999</td>
            <td>₹6,499</td>
            <td>18%</td>
            <td>
              <form action="add_to_cart.php" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"><input type="hidden" name="product_id" value="2"><button type="submit" class="product-btn">BUY NOW</button></form>
            </td>
          </tr>
          <tr>
            <td>GoodOne Studio</td>
            <td>₹10,999</td>
            <td>₹8,999</td>
            <td>18%</td>
            <td>
              <form action="add_to_cart.php" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"><input type="hidden" name="product_id" value="3"><button type="submit" class="product-btn">BUY NOW</button></form>
            </td>
          </tr>
        </table>
      </div>
    </section>
    <!-- OFFER SECTION -->
    <section class="features">
      <div class="feature-text">
        <small>LIMITED TIME</small>
        <h2>
          GET MORE.<br />
          PAY LESS.
        </h2>
        <p>
          Choose your favorite GoodOne headphones and enjoy special pricing
          while the offer lasts.
        </p>
        <a href="cart.php" class="btn"> ADD TO CART → </a>
      </div>
      <div class="feature-image">
        <img src="./images/1st-top-image.png" alt="GoodOne Headphones" />
      </div>
    </section>
    <!-- MORE INFORMATION -->
    <section class="comfort">
      <small>NEED HELP CHOOSING?</small>
      <h2>
        FIND YOUR<br />
        PERFECT<br />
        HEADPHONES.
      </h2>
      <p>Compare GoodOne products before making your choice.</p>
      <br />
      <a href="comparison.php" class="product-btn"> COMPARE PRODUCTS → </a>
    </section>
    <!-- QUICK LINKS -->
    <section class="about-bottom">
      <div>
        <small>GOODONE</small>
        <h2>
          READY<br />
          TO<br />
          LISTEN?
        </h2>
      </div>
      <div>
        <a href="product.php" class="product-btn"> VIEW PRODUCTS → </a>
        <br /><br />
        <a href="cart.php" class="product-btn"> VIEW CART → </a>
        <br /><br />
        <a href="checkout.php" class="product-btn"> CHECKOUT → </a>
      </div>
    </section>
    <!-- FOOTER -->
    <footer>
      <a href="index.php" class="footer-logo">
        <img src="./images/logo.png" alt="GoodOne" />
      </a>
      <div>
        <a href="index.php">HOME</a>
        <a href="product.php">PRODUCT</a>
        <a href="headphones.php">HEADPHONES</a>
        <a href="wireless.php">WIRELESS</a>
        <a href="specifications.php">SPECS</a>
        <a href="comparison.php">COMPARE</a>
        <a href="reviews.php">REVIEWS</a>
        <a href="features.php">FEATURES</a>
        <a href="offers.php">OFFERS</a>
        <a href="about.php">ABOUT</a>
        <a href="contact.php">CONTACT</a>
      </div>
      <p>© 2026 GOODONE. ALL RIGHTS RESERVED.</p>
    </footer>
  </body>
</html>
