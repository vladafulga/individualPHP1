<?php
session_start();


if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}


if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: dashboard.php");
    exit;
}
require_once "../config/db.php";

if (isset($_GET["delete_user"])) {

    $id = (int) $_GET["delete_user"];

    $stmt = $pdo->prepare("
        DELETE FROM users
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header("Location: admin.php");
    exit;
}

if (isset($_GET["delete_subscription"])) {

    $id = (int) $_GET["delete_subscription"];

    $stmt = $pdo->prepare("
        DELETE FROM subscriptions
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header("Location: admin.php");
    exit;
}

if (isset($_POST["create_admin"])) {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $phone = trim($_POST["phone"]);

    if (
        $name !== "" &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        strlen($password) >= 6
    ) {

        $stmt = $pdo->prepare("
            INSERT INTO users
            (name, email, password, phone, role)
            VALUES (?,?,?,?, 'admin')
        ");

        $stmt->execute([
            htmlspecialchars($name),
            htmlspecialchars($email),
            password_hash($password, PASSWORD_DEFAULT),
            htmlspecialchars($phone)
        ]);
    }

    header("Location: admin.php");
    exit;
}

$users = $pdo->query("
    SELECT *
    FROM users
    ORDER BY id DESC
")->fetchAll();

$subs = $pdo->query("
    SELECT subscriptions.*, users.name
    FROM subscriptions
    JOIN users
    ON subscriptions.user_id = users.id
    ORDER BY subscriptions.id DESC
")->fetchAll();
?>

<link rel="stylesheet" href="/fitness-tracker2/assets/style.css">

<div class="header">

    <a href="dashboard.php">Профиль</a>
    <a href="logout.php">Выход</a>

</div>

<div class="container">

    <h1>Админ панель</h1>

    <div class="card">

        <h2>Создать администратора</h2>

        <form method="POST">

            <input
                type="text"
                name="name"
                placeholder="Имя"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Пароль"
                required
            >

            <input
                type="text"
                name="phone"
                placeholder="Телефон"
                required
            >

            <button type="submit" name="create_admin">
                Создать admin
            </button>

        </form>

    </div>

    <div class="card">

        <h2>Пользователи</h2>

        <?php foreach ($users as $u): ?>

            <div class="card">

                <p>
                    <b>ID:</b>
                    <?= $u["id"] ?>
                </p>

                <p>
                    <b>Имя:</b>
                    <?= htmlspecialchars($u["name"]) ?>
                </p>

                <p>
                    <b>Email:</b>
                    <?= htmlspecialchars($u["email"]) ?>
                </p>

                <p>
                    <b>Роль:</b>
                    <?= htmlspecialchars($u["role"]) ?>
                </p>

                <a
                    href="?delete_user=<?= $u["id"] ?>"
                    class="forgot-link"
                    onclick="return confirm('Удалить пользователя?')"
                >
                    Удалить
                </a>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="card">

        <h2>Абонементы</h2>

        <?php foreach ($subs as $s): ?>

            <div class="card">

                <p>
                    <b>Пользователь:</b>
                    <?= htmlspecialchars($s["name"]) ?>
                </p>

                <p>
                    <b>План:</b>
                    <?= htmlspecialchars($s["plan"]) ?>
                </p>

                <p>
                    <b>Цена:</b>
                    <?= htmlspecialchars($s["price"]) ?>
                </p>

                <p>
                    <b>Дата:</b>
                    <?= htmlspecialchars($s["start_date"]) ?>
                </p>

                <a
                    href="?delete_subscription=<?= $s["id"] ?>"
                    class="forgot-link"
                    onclick="return confirm('Удалить абонемент?')"
                >
                    Удалить
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</div>