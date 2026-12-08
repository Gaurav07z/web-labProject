<?php
require_once "config/database.php";
require_once "config/session.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifyCsrf();
    $name = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || strlen($password) < 8 || $password !== $confirm) {
        $error = "Enter valid details. Password must be at least 8 characters and both passwords must match.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (fullname,email,phone,password) VALUES (?,?,?,?)");
            $stmt->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);
            header("Location: login.php?registered=1"); exit;
        } catch (PDOException $e) { $error = "This email may already be registered."; }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>GoodOne | Register</title><link rel="stylesheet" href="style.css"></head>
<body class="register-page"><main class="register-layout"><section class="register-showcase"><a href="index.php" class="register-brand"><img src="images/logo.png" alt="GoodOne"><span>Good<span>One</span></span></a><p class="register-kicker">WELCOME TO GOODONE</p><h1>Your Sound.<br>Your Style.<br><span>Your Account.</span></h1></section>
<section class="register-panel"><div class="register-card"><p class="register-label">GOODONE ACCOUNT</p><h2>Create Account</h2><?php if($error): ?><p><?= h($error) ?></p><?php endif; ?>
<form class="register-form" method="post" action="register.php"><input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
<div class="register-field"><label>Full Name</label><input name="fullname" required></div><div class="register-field"><label>Email</label><input type="email" name="email" required></div>
<div class="register-field"><label>Phone</label><input name="phone" required></div><div class="register-field"><label>Password</label><input type="password" name="password" minlength="8" required></div>
<div class="register-field"><label>Confirm Password</label><input type="password" name="confirm_password" minlength="8" required></div><label class="register-terms"><input type="checkbox" required> I agree to the GoodOne privacy policy</label>
<button class="register-submit">CREATE ACCOUNT →</button></form><a href="login.php" class="register-login">LOGIN →</a></div></section></main></body></html>
