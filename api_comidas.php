<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

function obtenerContenido(string $url): string|false
{
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 12);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response !== false) {
            return $response;
        }
    }

    return @file_get_contents($url);
}

if (isset($_GET['action']) && $_GET['action'] === 'cart_count') {
    $count = 0;
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += (int)($item['cantidad'] ?? 0);
        }
    }
    echo json_encode(['count' => $count]);
    exit;
}

$search = urlencode($_GET['search'] ?? 'wing');
$url = 'https://www.themealdb.com/api/json/v1/1/search.php?s=' . $search;
$response = obtenerContenido($url);

if ($response === false || $response === '') {
    echo json_encode(['meals' => []]);
    exit;
}

$data = json_decode($response, true);
if (!is_array($data) || !isset($data['meals'])) {
    echo json_encode(['meals' => []]);
    exit;
}

echo json_encode(['meals' => $data['meals']]);
