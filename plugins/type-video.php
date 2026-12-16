<?php

return [
    'type' => 'video',
    'name' => 'Video',
    'description' => 'Odtwarza plik wideo (MP4) z natywnym sterownikiem przeglądarki.',
    'usage' => 'W polu "url" podaj bezpośredni link do pliku MP4.',
    'example' => '{"type":"video","url":"https://example.com/video.mp4"}',
    'render' => static function (array $item, string $category): string {
        $url = safe_url($item['url'] ?? '');

        if ($url === '') {
            return '<div class="p-2 text-center h-100 d-flex flex-column justify-content-center">
                <div class="text-muted small">Nieprawidłowy adres URL</div>
            </div>';
        }

        return '<video class="card-img" controls preload="metadata">
            <source src="' . e($url) . '" type="video/mp4">
            Twoja przeglądarka nie wspiera wideo.
        </video>';
    },
];
