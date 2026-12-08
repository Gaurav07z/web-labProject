<?php
require_once "config/database.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: contact.php"); exit; }
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");
if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$message) exit("Please fill all required fields.");
$stmt = $pdo->prepare("INSERT INTO contact_messages (name,email,message) VALUES (?,?,?)");
$stmt->execute([$name,$email,$message]);
header("Location: contact.php?sent=1");
exit;
