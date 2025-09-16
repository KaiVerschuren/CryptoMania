<?php
header('Content-Type: application/json');
require_once '../includes/handling.php';

$wallets = handleGetWallet();

foreach ($wallets as &$row) {
    $row['timeFormatted'] = date('Y-m-d H:i:s', $row['timeUnix']);
}

echo json_encode($wallets);
