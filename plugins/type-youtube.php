<?php

return [
    'type' => 'youtube',
    'name' => 'YouTube',
    'description' => 'Osadza film z YouTube na podstawie ID wyciągniętego z URL.',
    'usage' => 'W polu "url" podaj link do filmu YouTube (dowolny format: youtube.com/watch?v=..., youtu.be/...).',
    'example' => '{"type":"youtube","url":"https://www.youtube.com/watch?v=dQw4w9WgXcQ"}',
    'render' => static function (array $item, string $category): string {
        $url = isset($item['url']) && is_string($item['url']) ? trim($item['url']) : '';

        if (!preg_match('~(?:youtu\.be/|v=|/embed/|/shorts/|/live/)([a-zA-Z0-9_-]{11})~i', $url, $matches)) {
            return '<p class="text-danger small mb-0">Nieprawidłowy URL YouTube</p>';
        }

        $youtubeId = $matches[1];

        return '<iframe width="600" height="388" align="center"
                src="https://www.youtube.com/embed/' . e($youtubeId) . '"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>';
    },
];
