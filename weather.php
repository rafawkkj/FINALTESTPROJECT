<?php
header('Content-Type: application/json');

require_once 'weather_api.php';

// CHAVE REAL (trocar pela sua OpenWeather)
$apiKey = "SUA_CHAVE_AQUI"; 

$weatherAPI = new WeatherAPI($apiKey);

// Recebe JSON
$input = json_decode(file_get_contents("php://input"), true);

$lat = $input['lat'] ?? null;
$lon = $input['lon'] ?? null;

if (!$lat || !$lon) {
    echo json_encode(["success" => false, "error" => "Coordenadas inválidas"]);
    exit;
}

// Busca clima REAL
$data = $weatherAPI->getWeatherByCoords($lat, $lon);

// Se falhar → fallback simples
if (!$data || !isset($data["weather"])) {
    echo json_encode(["success" => false, "error" => "Não foi possível obter o clima"]);
    exit;
}

$icon = $weatherAPI->mapIcon($data["weather"][0]["icon"]);

echo json_encode([
    "success" => true,
    "city" => $data["name"],
    "temp" => round($data["main"]["temp"]),
    "condition" => $data["weather"][0]["description"],
    "is_day" => intval($data["weather"][0]["icon"][2] === 'd'),
    "humidity" => $data["main"]["humidity"],
    "wind" => $data["wind"]["speed"],
    "icon" => $icon,
    "timestamp" => date("H:i")
]);
?>
