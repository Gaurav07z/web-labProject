<?php
require_once "config/database.php";
require_once "config/session.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifyCsrf();
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["fullname"];
        header("Location: index.php"); exit;
    }
    $error = "Incorrect email or password.";
}
?>
<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>GoodOne | Login</title><link rel="stylesheet" href="style.css"></head>
<body class="login-page"><main class="login-layout"><section class="login-showcase"><a href="index.php" class="login-brand"><img src="images/logo.png" alt="GoodOne"><span>GoodOne</span></a><p class="login-kicker">SOUND BEYOND LIMITS</p><h1>Experience<br><span>Better Sound</span><br>with GoodOne</h1></section>
<section class="login-panel"><div class="login-card"><p class="login-label">GOODONE ACCOUNT</p><h2>Welcome Back</h2><?php if($error): ?><p><?= h($error) ?></p><?php endif; ?>
<form class="login-form" method="post" action="login.php"><input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"><div class="login-field"><label>Email Address</label><input type="email" name="email" required></div><div class="login-field"><label>Password</label><input type="password" name="password" required></div>
<button class="login-submit">LOGIN →</button></form><a href="register.php" class="create-account">CREATE ACCOUNT →</a></div></section></main></body></html>
