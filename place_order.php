
<?php
require_once "config/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: checkout.php");
    exit;
}

verifyCsrf();

$cart = getCartDetails($pdo);

if (empty($cart["items"])) {
    exit("Your cart is empty.");
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$city = trim($_POST["city"] ?? "");
$address = trim($_POST["address"] ?? "");
$pin = trim($_POST["pin"] ?? "");
$payment = $_POST["payment"] ?? "";

if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $phone) ||
    $city === "" ||
    $address === "" ||
    !preg_match('/^[0-9]{6}$/', $pin) ||
    $payment !== "cod"
) {
    exit("Please enter valid details.");
}

foreach ($cart["items"] as $p) {
    if (
        (int)$p["quantity"] < 1 ||
        (int)$p["quantity"] > 20 ||
        (float)$p["price"] < 0
    ) {
        exit("Invalid product quantity or price.");
    }
}

$orderNo = "GO-" . date("Ymd") . "-" .
    strtoupper(bin2hex(random_bytes(3)));

try {
    $pdo->beginTransaction();

    $s = $pdo->prepare("
        INSERT INTO orders
        (order_number, user_id, customer_name, email, phone,
         city, address, pin, payment_method, subtotal, delivery, total)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $s->execute([
        $orderNo,
        $_SESSION["user_id"] ?? null,
        $name,
        $email,
        $phone,
        $city,
        $address,
        $pin,
        $payment,
        $cart["subtotal"],
        $cart["delivery"],
        $cart["total"]
    ]);

    $oid = (int)$pdo->lastInsertId();

    $i = $pdo->prepare("
        INSERT INTO order_items
        (order_id, product_id, product_name, unit_price, quantity, line_total)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($cart["items"] as $p) {
        $i->execute([
            $oid,
            $p["id"],
            $p["name"],
            $p["price"],
            $p["quantity"],
            $p["line_total"]
        ]);
    }

    $pdo->commit();

    $_SESSION["cart"] = [];
    $_SESSION["last_order_id"] = $oid;

    header("Location: bill.php?id=" . $oid);
    exit;
} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    exit("Order could not be saved. Please check the database.");
}
