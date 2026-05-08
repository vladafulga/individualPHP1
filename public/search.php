<?php require_once "../config/db.php"; ?>

<form method="GET">
<input name="q" placeholder="Поиск тренера">
<button>Найти</button>
</form>

<?php
if (!empty($_GET['q'])) {

$q = "%".$_GET['q']."%";

$stmt = $pdo->prepare("SELECT * FROM trainers WHERE specialization LIKE ?");
$stmt->execute([$q]);

while ($t = $stmt->fetch()):
?>

<link rel="stylesheet" href="/fitness-tracker2/assets/style.css">

<div class="card">
<?= $t['name'] ?> - <?= $t['specialization'] ?>
</div>
<?php endwhile; }
?>