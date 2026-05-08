<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];


$stmt = $pdo->prepare("
    SELECT *
    FROM subscriptions
    WHERE user_id = ?
    ORDER BY id DESC
");

$stmt->execute([$user_id]);

$subscriptions = $stmt->fetchAll();
?>

<link rel="stylesheet" href="/fitness-tracker2/assets/style.css">

<div class="header">

    <a href="profile.php">Профиль</a>

    <?php if ($_SESSION["role"] === "admin"): ?>
        <a href="admin.php">Админка</a>
    <?php endif; ?>

    <a href="logout.php">Выход</a>

</div>

<div class="container">

    <h1>Личный кабинет</h1>


    <div class="grid">

        <a href="profile.php" class="menu-card">
            Мой профиль
        </a>

        <a href="buy_subscription.php" class="menu-card buy">
            Купить абонемент
        </a>

        <a href="search.php" class="menu-card">
            Поиск
        </a>

    </div>

    <br><br>

    <div class="card">

        <h2>Мои абонементы</h2>

        <?php if (count($subscriptions) > 0): ?>

            <?php foreach ($subscriptions as $sub): ?>

                <div class="card">

                    <p><b>План:</b> <?= htmlspecialchars($sub["plan"]) ?></p>
                    <p><b>Цена:</b> <?= htmlspecialchars($sub["price"]) ?> лей</p>
                    <p><b>Дата начала:</b> <?= htmlspecialchars($sub["start_date"]) ?></p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>У вас пока нет абонементов</p>

        <?php endif; ?>

    </div>

</div>