<?php

$fetchWeatherData = static function (string $location): ?array {
    $location = trim($location);
    if ($location === '') {
        return null;
    }

    if (preg_match('/^(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)$/', $location, $m)) {
        $lat = $m[1];
        $lon = $m[2];
        $cityName = $location;
    } else {
        $geoUrl = 'https://geocoding-api.open-meteo.com/v1/search?name=' . rawurlencode($location) . '&count=1&language=pl&format=json';
        $geoContext = stream_context_create(['http' => ['timeout' => 5]]);
        $geoResult = @file_get_contents($geoUrl, false, $geoContext);
        if ($geoResult === false) {
            return null;
        }

        $geoData = json_decode($geoResult, true);
        if (!is_array($geoData) || empty($geoData['results'][0]) || !is_array($geoData['results'][0])) {
            return null;
        }

        $first = $geoData['results'][0];
        if (!isset($first['latitude'], $first['longitude'], $first['name'])) {
            return null;
        }

        $lat = $first['latitude'];
        $lon = $first['longitude'];
        $cityName = (string)$first['name'];
        if (!empty($first['admin1'])) {
            $cityName .= ', ' . $first['admin1'];
        }
    }

    $weatherUrl = 'https://api.open-meteo.com/v1/forecast?latitude=' . rawurlencode((string)$lat)
        . '&longitude=' . rawurlencode((string)$lon)
        . '&daily=temperature_2m_max,temperature_2m_min,weathercode,precipitation_sum,wind_speed_10m_max'
        . '&timezone=auto&forecast_days=2';
    $weatherContext = stream_context_create(['http' => ['timeout' => 5]]);
    $weatherResult = @file_get_contents($weatherUrl, false, $weatherContext);
    if ($weatherResult === false) {
        return null;
    }

    $weatherData = json_decode($weatherResult, true);
    if (!is_array($weatherData) || empty($weatherData['daily']) || !is_array($weatherData['daily'])) {
        return null;
    }

    return [
        'city' => $cityName,
        'daily' => $weatherData['daily'],
    ];
};

$weatherCodeToIcon = static function (int $code): string {
    if ($code === 0) return '☀️';
    if ($code <= 3) return '⛅';
    if ($code <= 48) return '🌫️';
    if ($code <= 57) return '🌦️';
    if ($code <= 67) return '🌧️';
    if ($code <= 77) return '🌨️';
    if ($code <= 82) return '🌧️';
    if ($code <= 86) return '🌨️';
    return '⛈️';
};

$weatherCodeToLabel = static function (int $code): string {
    if ($code === 0) return 'Bezchmurnie';
    if ($code <= 3) return 'Częściowo pochmurnie';
    if ($code <= 48) return 'Mgła';
    if ($code <= 57) return 'Mżawka';
    if ($code <= 67) return 'Deszcz';
    if ($code <= 77) return 'Śnieg';
    if ($code <= 82) return 'Deszcz';
    if ($code <= 86) return 'Śnieg';
    return 'Burza';
};

return [
    'type' => 'weather',
    'name' => 'Pogoda',
    'description' => 'Wyświetla prognozę pogody dla wybranej lokalizacji. Opcjonalnie można wybrać dzień.',
    'usage' => 'W polu "location" podaj nazwę miasta (np. Warsaw) lub współrzędne (np. 52.237,21.017). Dodaj "day": "today" lub "day": "tomorrow" aby wybrać konkretny dzień.',
    'example' => '{"type":"weather","location":"Warsaw","day":"today"}',
    'render' => static function (array $item, string $category) use ($fetchWeatherData, $weatherCodeToIcon, $weatherCodeToLabel): string {
        $location = trim((string)($item['location'] ?? $item['url'] ?? ''));
        $data = $fetchWeatherData($location);

        if ($data === null) {
            return '<div class="p-2 text-center h-100 d-flex flex-column justify-content-center">
                <div class="h5 mb-1">🌤️ Pogoda</div>
                <div class="text-muted small">Brak danych dla: ' . e($location) . '</div>
            </div>';
        }

        $days = $data['daily'];
        $dayParam = $item['day'] ?? '';
        if ($dayParam === 'today') {
            $dayIndexes = [0];
        } elseif ($dayParam === 'tomorrow') {
            $dayIndexes = [1];
        } else {
            $dayIndexes = [0, 1];
        }

        $dayLabels = ['Dziś', 'Jutro'];
        $output = '<div class="p-2 h-100">';
        $output .= '<div class="text-center fw-bold mb-2">' . e($data['city']) . '</div>';

        foreach ($dayIndexes as $i) {
            if (!isset(
                $days['time'][$i],
                $days['temperature_2m_max'][$i],
                $days['temperature_2m_min'][$i],
                $days['weathercode'][$i]
            )) {
                continue;
            }

            $tMax = $days['temperature_2m_max'][$i];
            $tMin = $days['temperature_2m_min'][$i];
            $code = (int)$days['weathercode'][$i];
            $precip = (float)($days['precipitation_sum'][$i] ?? 0);
            $wind = (float)($days['wind_speed_10m_max'][$i] ?? 0);
            $icon = $weatherCodeToIcon($code);
            $label = $weatherCodeToLabel($code);

            $output .= '<div class="d-flex align-items-center mb-2 pb-2 border-bottom">';
            $output .= '<div class="text-center me-2" style="font-size:1.8rem">' . $icon . '</div>';
            $output .= '<div class="flex-grow-1">';
            $output .= '<div class="fw-bold">' . e($dayLabels[$i] ?? '') . '</div>';
            $output .= '<div class="small text-muted">' . e($label) . '</div>';
            $output .= '<div class="small">' . e($tMin) . '°C / ' . e($tMax) . '°C</div>';
            $output .= '<div class="small text-muted">💧 ' . e(number_format($precip, 1)) . ' mm | 💨 ' . e(round($wind)) . ' km/h</div>';
            $output .= '</div></div>';
        }

        $output .= '</div>';
        return $output;
    },
];
