<?php

return [
    'type' => 'image',
    'name' => 'Image',
    'description' => 'Wyświetla obraz z opcjonalnym fallbackiem offline.',
    'usage' => 'W polu "url" podaj bezpośredni link do obrazu (jpg, png, gif, webp).',
    'example' => '{"type":"image","url":"https://example.com/image.jpg"}',
    'render' => static function (array $item, string $category): string {
        $url = safe_url($item['url'] ?? '');

        if ($url === '') {
            return '<div class="p-2 text-center h-100 d-flex flex-column justify-content-center">
                <div class="text-muted small">Nieprawidłowy adres URL</div>
            </div>';
        }

        $viewUrl = 'index.php?op=viewimage&img=' . rawurlencode($url);
        $offlineJs = e(addslashes(DEFAULT_OFFLINE));

        return '<a href="' . e($viewUrl) . '">
            <img class="card-img img-fluid"
                 src="' . e($url) . '"
                 alt="' . e($category) . '"
                 loading="lazy"
                 onerror="this.onerror=null;this.src=\'' . $offlineJs . '\';">
            </a>';
    },
];
