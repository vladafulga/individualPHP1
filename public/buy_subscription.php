<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$error = "";

$plans = [
    "1" => 550,
    "3" => 1500,
    "6" => 2500
];

if ($_POST) {

    $plan = $_POST["plan"] ?? "";
    $start_date = $_POST["start_date"] ?? "";

    if ($plan === "") {
        $error = "Выберите план";
    }
    elseif ($start_date === "") {
        $error = "Выберите дату";
    }
    elseif (!isset($plans[$plan])) {
        $error = "Неверный план";
    }
    else {

        $price = $plans[$plan];

        $stmt = $pdo->prepare("
            INSERT INTO subscriptions (user_id, plan, price, start_date)
            VALUES (?,?,?,?)
        ");

        $stmt->execute([
            $user_id,
            $plan,
            $price,
            $start_date
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<link rel="stylesheet" href="/fitness-tracker2/assets/style.css">

<div class="container">

<h2>Купить абонемент</h2>

<?php if ($error): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

    <select name="plan" required>
        <option value="">Выберите абонемент (срок)</option>
        <option value="1">1 месяц — 550 лей</option>
        <option value="3">3 месяца — 1500 лей</option>
        <option value="6">6 месяцев — 2500 лей</option>
    </select>

    <input
        type="date"
        name="start_date"
        required
        placeholder="Дата начала абонемента"
    >

    <button type="submit">
        Купить абонемент
    </button>

</form>

</div>