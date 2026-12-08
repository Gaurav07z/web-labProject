<?php
require_once "config/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: checkout.php");
    exit;
}

$cart = getCartDetails($pdo);
if (!$cart["items"]) exit("Your cart is empty.");

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$city = trim($_POST["city"] ?? "");
$address = trim($_POST["address"] ?? "");
$pin = trim($_POST["pin"] ?? "");
$payment = $_POST["payment"] ?? "cod";

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || !$city || !$address || !preg_match('/^[0-9]{6}$/', $pin) || $payment !== "cod") {
    exit("Please enter valid checkout information and try again.");
}

$orderNumber = "GO-" . date("Ymd") . "-" . strtoupper(bin2hex(random_bytes(3)));

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO orders
        (order_number, user_id, customer_name, email, phone, city, address, pin, payment_method, subtotal, delivery, total)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $orderNumber, $_SESSION["user_id"] ?? null, $name, $email, $phone,
        $city, $address, $pin, $payment, $cart["subtotal"], $cart["delivery"], $cart["total"]
    ]);
    $orderId = (int)$pdo->lastInsertId();

    $itemStmt = $pdo->prepare("INSERT INTO order_items
        (order_id, product_id, product_name, unit_price, quantity, line_total)
        VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($cart["items"] as $item) {
        $itemStmt->execute([
            $orderId, $item["id"], $item["name"], $item["price"],
            $item["quantity"], $item["line_total"]
        ]);
    }

    $pdo->commit();
    $_SESSION["cart"] = [];
    header("Location: bill.php?id=" . $orderId);
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    exit("We could not place your order. Please check the database and try again.");
}
