<?php
require_once "config/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: product.php");
    exit;
}

$productId = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT) ?: 1;

$stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$stmt->execute([$productId]);

if (!$productId || !$stmt->fetch()) {
    exit("Invalid product.");
}

$_SESSION["cart"][$productId] = min(20, ($_SESSION["cart"][$productId] ?? 0) + max(1, $quantity));
header("Location: cart.php");
exit;
