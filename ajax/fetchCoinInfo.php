<?php
require '../vendor/autoload.php'; 
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../'); 
$dotenv->load();

$apiKey = $_ENV['API_KEY'];
$rank = isset($_GET['rank']) ? $_GET['rank'] : "bitcoin"; // string
$start = isset($_GET['start']) ? $_GET['start'] : 0;
$end = isset($_GET['end']) ? $_GET['end'] : time() * 1000;

// --- 1. Get current coin data ---
$metaUrl = "https://rest.coincap.io/v3/assets/{$rank}";

$chMeta = curl_init($metaUrl);
curl_setopt($chMeta, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($chMeta, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chMeta, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $apiKey"
]);

$responseMeta = curl_exec($chMeta);

if (curl_errno($chMeta)) {
    echo json_encode(["error" => curl_error($chMeta)]);
    exit;
}

curl_close($chMeta);
$metaData = json_decode($responseMeta, true);
if (!isset($metaData['data'])) {
    echo json_encode(["error" => "Coin not found"]);
    exit;
}
$currentCoin = $metaData['data'];

// --- 2. Get historical data ---
$historyUrl = "https://rest.coincap.io/v3/assets/{$rank}/history?interval=d1&start={$start}&end={$end}";

$chHistory = curl_init($historyUrl);
curl_setopt($chHistory, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($chHistory, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chHistory, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $apiKey"
]);

$responseHistory = curl_exec($chHistory);

if (curl_errno($chHistory)) {
    echo json_encode(["error" => curl_error($chHistory)]);
    exit;
}

curl_close($chHistory);
$historyData = json_decode($responseHistory, true);
if (!isset($historyData['data']) || !is_array($historyData['data'])) {
    echo json_encode(["error" => "No historical data found"]);
    exit;
}

// --- 3. Return combined response ---
$output = [
    "id" => $currentCoin['id'],
    "short" => $currentCoin['symbol'],
    "coin" => $currentCoin['name'],
    "price" => "$" . number_format($currentCoin['priceUsd'], 2),
    "marketCap" => "$" . number_format($currentCoin['marketCapUsd'], 0),
    "change24h" => number_format($currentCoin['changePercent24Hr'], 2) . "%",
    "link" => $currentCoin['explorer'] ?? "#",
    "rank" => (int) $currentCoin['rank'],
    "volumeUsd24Hr" => "$" . number_format($currentCoin['volumeUsd24Hr'], 0),
    "supply" => number_format($currentCoin['supply'], 0),
    "history" => $historyData['data'] // attach historical data array
];

header('Content-Type: application/json');
echo json_encode($output);
