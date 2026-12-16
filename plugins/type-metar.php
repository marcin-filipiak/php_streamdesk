<?php

require_once __DIR__ . '/../model/MetarModel.php';

return [
    'type' => 'metar',
    'name' => 'METAR',
    'description' => 'Wyświetla komunikat METAR dla lotniska ICAO (np. EPKK).',
    'usage' => 'W polu "location" wpisz kod ICAO lotniska (4 litery).',
    'example' => '{"type":"metar","location":"EPKK"}',
    'render' => static function (array $item, string $category): string {
        $code = MetarModel::normalizeCode($item['location'] ?? $item['url'] ?? '');
        $metar = $code !== '' ? MetarModel::fetch($code) : '';
        $hasMetar = $metar !== '';

        $html = '<div class="p-2 text-center h-100 d-flex flex-column justify-content-center" data-metar-code="' . e($code) . '">';
        $html .= '<div class="metar-code h5 mb-1">' . e($code !== '' ? $code : '---') . '</div>';
        $html .= '<div class="metar-raw small font-monospace text-break' . ($hasMetar ? '' : ' d-none') . '">' . e($metar) . '</div>';
        $html .= '<div class="metar-empty text-muted small' . ($hasMetar ? ' d-none' : '') . '">Brak danych METAR</div>';
        $html .= '<div class="mt-1"><small class="text-muted metar-time">' . e(date('H:i:s')) . '</small></div>';
        $html .= '</div>';

        return $html;
    },
];
