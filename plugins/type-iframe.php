<?php

return [
    'type' => 'iframe',
    'name' => 'Iframe',
    'description' => 'Osadza zewnętrzną stronę w ramce iframe.',
    'usage' => 'W polu "url" podaj adres strony do osadzenia. Opcjonalnie dodaj "refresh": true, aby ramka odświeżała się automatycznie.',
    'example' => '{"type":"iframe","url":"https://example.com"}',
    'render' => static function (array $item, string $category): string {
        $url = safe_url($item['url'] ?? '');

        if ($url === '') {
            return '<div class="p-2 text-center h-100 d-flex flex-column justify-content-center">
                <div class="text-muted small">Nieprawidłowy adres URL</div>
            </div>';
        }

        $escapedUrl = e($url);
        $refreshAttr = !empty($item['refresh']) ? ' class="js-refresh-iframe"' : '';

        return '<div class="plugin-iframe">
            <iframe' . $refreshAttr . ' src="' . $escapedUrl . '" loading="lazy"></iframe>
            <a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary iframe-open-btn">Otwórz w nowej karcie</a>
        </div>';
    },
];
