<?php
/**
 * StreamDesk – Content Aggregator
 *
 * Open source project under MIT License.
 * Author: Marcin Filipiak
 *
 * Description: A universal content aggregator that displays images, videos, YouTube videos,
 * and embedded pages in a responsive card grid layout.
 */

class DataModel {
    private array $data = [];

    public function __construct(string $jsonFile) {
        if (!is_file($jsonFile)) {
            return;
        }

        $content = file_get_contents($jsonFile);
        if ($content === false) {
            return;
        }

        $decoded = json_decode($content, true);
        $this->data = is_array($decoded) ? $decoded : [];
    }

    public function getLinks(): array {
        $links = $this->data['links'] ?? [];
        return is_array($links) ? $links : [];
    }

    public function getMedia(): array {
        $media = $this->data['media'] ?? [];
        return is_array($media) ? $media : [];
    }
}
