<?php

require_once __DIR__ . '/../helpers.php';

class PluginManager {
    private array $plugins = [];

    public function __construct(string $pluginsDir) {
        $files = glob(rtrim($pluginsDir, '/\\') . '/type-*.php');
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            $plugin = require $file;

            if (!is_array($plugin)) {
                continue;
            }

            $type = $plugin['type'] ?? null;
            if (!is_string($type) || $type === '' || !isset($plugin['render']) || !is_callable($plugin['render'])) {
                continue;
            }

            $plugin['name'] = isset($plugin['name']) && is_string($plugin['name']) ? $plugin['name'] : $type;
            $plugin['description'] = isset($plugin['description']) ? (string)$plugin['description'] : '';
            $plugin['usage'] = isset($plugin['usage']) ? (string)$plugin['usage'] : '';
            $plugin['example'] = isset($plugin['example']) ? (string)$plugin['example'] : '';

            $this->plugins[$type] = $plugin;
        }
    }

    public function has(string $type): bool {
        return isset($this->plugins[$type]);
    }

    public function render(string $type, array $item, string $category): string {
        if (!$this->has($type)) {
            return '<p class="text-danger small mb-0">Nieznany typ: ' . e($type) . '</p>';
        }

        return (string)($this->plugins[$type]['render'])($item, $category);
    }

    public function getAll(): array {
        $list = [];

        foreach ($this->plugins as $plugin) {
            $list[] = [
                'type' => $plugin['type'],
                'name' => $plugin['name'],
                'description' => $plugin['description'],
                'usage' => $plugin['usage'],
                'example' => $plugin['example'],
            ];
        }

        return $list;
    }
}
