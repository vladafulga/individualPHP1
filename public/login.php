<?php
session_start();
require_once "../config/db.php";

if ($_POST) {

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$_POST['email']]);
$user = $stmt->fetch();

if ($user && password_verify($_POST['password'], $user['password'])) {

$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];

header("Location: dashboard.php");
exit;
}
}
?>

<link rel="stylesheet" href="http://localhost/fitness-tracker2/assets/style.css"><h2>Вход</h2>
<p>TRACK YOUR RESULTS</p>

<form method="POST">
<input name="email" placeholder="Введите email">
<input type="password" name="password" placeholder="Введите пароль">
<button>Войти</button>
</form>

<a href="forgot_password.php" class="forgot-link">
    Забыли пароль?
</a>