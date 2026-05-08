<?php
session_start();
require_once "../config/db.php";

$id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
UPDATE subscriptions SET status='cancelled' WHERE user_id=?
");

$stmt->execute([$id]);

header("Location: dashboard.php");