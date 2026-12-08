<?php
require_once "config/functions.php";
if($_SERVER["REQUEST_METHOD"]!=="POST"){header("Location: product.php");exit;}
verifyCsrf();
$id=filter_input(INPUT_POST,"product_id",FILTER_VALIDATE_INT);$qty=filter_input(INPUT_POST,"quantity",FILTER_VALIDATE_INT)?:1;
$stmt=$pdo->prepare("SELECT id FROM products WHERE id=?");$stmt->execute([$id]);
if(!$id||!$stmt->fetch())exit("Invalid product.");
$_SESSION["cart"][$id]=min(20,($_SESSION["cart"][$id]??0)+max(1,$qty));
header("Location: cart.php");exit;
