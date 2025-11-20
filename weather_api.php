<?php
class WeatherAPI {
    private $apiKey;
    private $baseUrl = 'https://api.openweathermap.org/data/2.5';

    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }

    // Requisição via cURL
    private function request($url) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false
        ]);

        $response = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code === 200) {
            return json_decode($response, true);
        }

        return null;
    }

    public function getWeatherByCoords($lat, $lon) {
        $url = "{$this->baseUrl}/weather?lat={$lat}&lon={$lon}&appid={$this->apiKey}&units=metric&lang=pt_br";
        return $this->request($url);
    }

    public function getWeatherByCity($city) {
        $url = "{$this->baseUrl}/weather?q={$city}&appid={$this->apiKey}&units=metric&lang=pt_br";
        return $this->request($url);
    }

    // Mapeamento de ícones OpenWeather → emojis usados no front
    public function mapIcon($icon) {
        $map = [
            '01d' => '☀️', '01n' => '🌙',
            '02d' => '⛅', '02n' => '🌙☁️',
            '03d' => '☁️', '03n' => '☁️',
            '04d' => '☁️', '04n' => '☁️',
            '09d' => '🌧️', '09n' => '🌧️',
            '10d' => '🌦️', '10n' => '🌙🌧️',
            '11d' => '⛈️', '11n' => '⛈️',
            '13d' => '❄️', '13n' => '❄️',
            '50d' => '🌫️', '50n' => '🌫️'
        ];

        return $map[$icon] ?? '🌤️';
    }
}
?>
