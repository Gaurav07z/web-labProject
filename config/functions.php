<?php
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/session.php";

function getProducts(PDO $pdo): array {
    return $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll();
}

function getCartDetails(PDO $pdo): array {
    $items = [];
    $subtotal = 0;
    foreach ($_SESSION["cart"] as $id => $quantity) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([(int)$id]);
        $product = $stmt->fetch();
        if (!$product) continue;
        $quantity = max(1, min(20, (int)$quantity));
        $lineTotal = (float)$product["price"] * $quantity;
        $product["quantity"] = $quantity;
        $product["line_total"] = $lineTotal;
        $items[] = $product;
        $subtotal += $lineTotal;
    }
    return ["items" => $items, "subtotal" => $subtotal, "delivery" => 0, "total" => $subtotal];
}

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function csrfToken(): string {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}
function verifyCsrf(): void {
    $token = $_POST["csrf_token"] ?? "";
    if (!$token || !hash_equals($_SESSION["csrf_token"] ?? "", $token)) {
        http_response_code(403);
        exit("Invalid request token. Refresh the page and try again.");
    }
}
