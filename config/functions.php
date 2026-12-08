
<?php
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/session.php";

function getCartDetails(PDO $pdo): array
{
    $items = [];
    $subtotal = 0;
    $cart = $_SESSION["cart"] ?? [];

    foreach ($cart as $id => $quantity) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

        if (!$id || $id < 1 || !$quantity || $quantity < 1 || $quantity > 20) {
            continue;
        }

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if (!$product) {
            continue;
        }

        $product["quantity"] = $quantity;
        $product["line_total"] = (float)$product["price"] * $quantity;

        $items[] = $product;
        $subtotal += $product["line_total"];
    }

    return [
        "items" => $items,
        "subtotal" => $subtotal,
        "delivery" => 0,
        "total" => $subtotal
    ];
}

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function csrfToken(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function verifyCsrf(): void
{
    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        http_response_code(403);
        exit("Invalid security token. Please refresh and try again.");
    }
}
function getProducts(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    return $stmt->fetchAll();
}