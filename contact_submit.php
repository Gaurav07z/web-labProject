<?php
require_once "config/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit;
}

verifyCsrf();
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$message) {
    exit("Please fill all required fields correctly.");
}

$stmt = $pdo->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
$stmt->execute([$name,$email,$phone,$subject,$message]);

header("Location: contact.php?sent=1");
exit;
