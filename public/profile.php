<?php
session_start();
require_once "../config/db.php";

$id = $_SESSION['user_id'];

if ($_POST) {
$stmt = $pdo->prepare("UPDATE users SET name=?, phone=? WHERE id=?");
$stmt->execute([$_POST['name'], $_POST['phone'], $id]);
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>
<link rel="stylesheet" href="/fitness-tracker2/assets/style.css">

<form method="POST">
<input name="name" value="<?= $user['name'] ?>">
<input name="phone" value="<?= $user['phone'] ?>">
<button>Сохранить</button>
</form>