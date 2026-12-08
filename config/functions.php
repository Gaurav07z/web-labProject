<?php
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/session.php";
function getProducts(PDO $pdo): array { return $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll(); }
function getCartDetails(PDO $pdo): array {
    $items=[]; $subtotal=0;
    foreach ($_SESSION["cart"] as $id=>$quantity) {
        $stmt=$pdo->prepare("SELECT * FROM products WHERE id=?"); $stmt->execute([(int)$id]); $p=$stmt->fetch();
        if(!$p) continue;
        $quantity=max(1,min(20,(int)$quantity)); $p["quantity"]=$quantity;
        $p["line_total"]=(float)$p["price"]*$quantity; $items[]=$p; $subtotal+=$p["line_total"];
    }
    return ["items"=>$items,"subtotal"=>$subtotal,"delivery"=>0,"total"=>$subtotal];
}
function h($v): string { return htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8"); }
function csrfToken(): string { if(empty($_SESSION["csrf_token"])) $_SESSION["csrf_token"]=bin2hex(random_bytes(32)); return $_SESSION["csrf_token"]; }
function verifyCsrf(): void { $t=$_POST["csrf_token"]??""; if(!$t||!hash_equals($_SESSION["csrf_token"]??"",$t)){http_response_code(403);exit("Invalid request. Refresh the page.");} }
