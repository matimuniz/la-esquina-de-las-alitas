<?php
header('Content-Type: application/json');

$apiKey = getenv('OPENWEATHER_API_KEY') ?: '';
$city = 'Guayaquil';

function climaDemo(): array
{
    return [
        'temp' => 31,
        'description' => 'Soleado (modo demo)',
        'icon' => '01d'
    ];
}

function obtenerContenido(string $url): string|false
{
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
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

if ($apiKey === '' || $apiKey === 'YOUR_OPENWEATHER_API_KEY') {
    echo json_encode(climaDemo());
    exit;
}

$url = 'https://api.openweathermap.org/data/2.5/weather?q=' . urlencode($city) . '&units=metric&lang=es&appid=' . $apiKey;
$response = obtenerContenido($url);

if ($response === false || $response === '') {
    echo json_encode(climaDemo());
    exit;
}

$data = json_decode($response, true);

if (!is_array($data) || !isset($data['main']['temp']) || !isset($data['weather'][0]['description'])) {
    echo json_encode(climaDemo());
    exit;
}

echo json_encode([
    'temp' => round($data['main']['temp']),
    'description' => $data['weather'][0]['description'] ?? 'Sin datos',
    'icon' => $data['weather'][0]['icon'] ?? '01d'
]);
