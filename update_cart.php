
<?php
require_once "config/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cart.php");
    exit;
}

verifyCsrf();

$id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";

if ($id && $id > 0 && isset($_SESSION["cart"][$id])) {
    $quantity = (int)$_SESSION["cart"][$id];

    if ($action === "increase") {
        $_SESSION["cart"][$id] = min(20, $quantity + 1);
    } elseif ($action === "decrease") {
        $quantity--;

        if ($quantity < 1) {
            unset($_SESSION["cart"][$id]);
        } else {
            $_SESSION["cart"][$id] = $quantity;
        }
    } elseif ($action === "remove") {
        unset($_SESSION["cart"][$id]);
    }
}

header("Location: cart.php");
exit;
