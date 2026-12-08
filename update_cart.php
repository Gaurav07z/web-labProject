<?php
require_once "config/session.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cart.php");
    exit;
}

$id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";

if ($id && isset($_SESSION["cart"][$id])) {
    if ($action === "increase") {
        $_SESSION["cart"][$id] = min(20, $_SESSION["cart"][$id] + 1);
    } elseif ($action === "decrease") {
        $_SESSION["cart"][$id]--;
        if ($_SESSION["cart"][$id] < 1) unset($_SESSION["cart"][$id]);
    } elseif ($action === "remove") {
        unset($_SESSION["cart"][$id]);
    }
}

header("Location: cart.php");
exit;
