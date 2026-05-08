<?php
require_once "../config/db.php";

if ($_POST) {

$stmt = $pdo->prepare("
    INSERT INTO users (name, email, password, phone, role)
    VALUES (?,?,?,?, 'user')
");

$stmt->execute([
$_POST['name'],
$_POST['email'],
password_hash($_POST['password'], PASSWORD_DEFAULT),
$_POST['phone']
]);

header("Location: login.php");
}
?>
<link rel="stylesheet" href="/fitness-tracker2/assets/style.css">

<form method="POST">
<h2>Регистрация</h2>

<input name="name" placeholder="Ваше имя" required>
<input name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Пароль (мин. 6 символов)" required>
<input name="phone" placeholder="Телефон" required> 

<button>Создать</button>
</form>