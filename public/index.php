<?php
require_once "../config/db.php";
session_start();
?>

<link rel="stylesheet" href="/fitness-tracker2/assets/style.css">

<body>

<div class="header">
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="login.php" class="btn small">Вход</a>
        <a href="register.php" class="btn small secondary">Регистрация</a>
    <?php else: ?>
        <a href="dashboard.php" class="btn small">Кабинет</a>
        <a href="logout.php" class="btn small secondary">Выход</a>
    <?php endif; ?>
</div>

<div class="container">

    <h1>FITNESS CLUB</h1>
    <p>TRACK YOUR RESULTS</p>

    <h2>Тренеры</h2>

    <div class="grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM trainers");
        while ($t = $stmt->fetch()):
        ?>
        <div class="card">
            <img src="/fitness-tracker/assets/img/<?= $t['photo'] ?>"
                 style="width:20%; border-radius:10px; margin-bottom:10px;">

            <h3><?= htmlspecialchars($t['name']) ?></h3>
            <p><?= htmlspecialchars($t['specialization']) ?></p>
        </div>
        <?php endwhile; ?>
    </div>

    <h2>Абонементы</h2>

    <div class="grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM plans");
        while ($p = $stmt->fetch()):
        ?>
        <div class="card">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p><?= $p['price'] ?> лей</p>
            <p><?= $p['duration'] ?> мес.</p>
        </div>
        <?php endwhile; ?>
    </div>

    <h2>Локация</h2>

<div class="card">

    <p>Chișinău, Fitness Club Premium</p>

</div>

</div>

</body>