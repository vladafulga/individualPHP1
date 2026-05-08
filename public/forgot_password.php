<?php
require_once "../config/db.php";

if ($_POST) {

$stmt = $pdo->prepare("UPDATE users SET password=? WHERE email=?");

$stmt->execute([
password_hash($_POST['password'], PASSWORD_DEFAULT),
$_POST['email']
]);

echo "Пароль обновлён";
}
?>
<link rel="stylesheet" href="/fitness-tracker2/assets/style.css">

<form method="POST">
<input name="email" placeholder="Введите ваш email" required>
<button>Сбросить</button>
</form>