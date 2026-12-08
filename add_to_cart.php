
<?php
require_once "config/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: product.php");
    exit;
}

verifyCsrf();

$id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
$qty = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Invalid product.");
}

$qty = $qty ?: 1;
$qty = max(1, min(20, $qty));

$stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    exit("Invalid product.");
}

$currentQty = (int)($_SESSION["cart"][$id] ?? 0);
$_SESSION["cart"][$id] = min(20, $currentQty + $qty);

header("Location: cart.php");
exit;
