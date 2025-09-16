<?php
require '../vendor/autoload.php'; 
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../'); 
$dotenv->load();

$apiKey = $_ENV['API_KEY'];
$apiUrl = "https://rest.coincap.io/v3/assets?limit=10";

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $apiKey"
]);

$response = curl_exec($ch);

if(curl_errno($ch)){
    echo json_encode(["error" => curl_error($ch)]);
    exit;
}

curl_close($ch);

// Decode API response
$data = json_decode($response, true);

$coins = [];
foreach ($data['data'] as $item) {
    $coins[] = [
        "short" => $item['symbol'],
        "coin" => $item['name'],
        "price" => "$" . number_format($item['priceUsd'], 2),
        "marketCap" => "$" . number_format($item['marketCapUsd'], 0),
        "change24h" => number_format($item['changePercent24Hr'], 2) . "%",
        "link" => $item['explorer'] ?? "#",
        "rank" => (int)$item['rank'],
        "id" => $item['id'],
    ];
}

// Return only the array
header('Content-Type: application/json');
echo json_encode($coins);
