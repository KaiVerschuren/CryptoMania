<?php
require_once __DIR__ . '/../includes/handling.php';
session_start();

$coinId = $_POST['coinId'] ?? null;
$rank   = $_POST['rank'] ?? null;
$coin   = $_POST['coin'] ?? null;
$short  = $_POST['short'] ?? null;
$price  = $_POST['price'] ?? null;
$marketCap = $_POST['marketCap'] ?? null;

if (!$coinId || !$rank || !$coin || !$short || !$price || !$marketCap) {
    $_SESSION['error'] = "Missing data!";
}

handleAddToWallet($coinId, $rank, $coin, $short, $price, $marketCap);
