<?php

require_once __DIR__ . '/../includes/handling.php';

$id = $_GET['id'] ?? null;

$coin = handleGetSingleCoin($id);

header('Content-Type: application/json');
echo json_encode($coin);
