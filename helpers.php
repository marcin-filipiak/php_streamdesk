<?php
/**
 * StreamDesk – shared helper functions.
 */

if (!function_exists('e')) {
    /**
     * Escape a value for safe output in HTML.
     */
    function e($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('is_safe_url')) {
    /**
     * Check whether a URL can be safely used in src/href attributes.
     * Relative URLs are accepted; absolute URLs must use an allowed scheme.
     *
     * @param string[] $allowedSchemes
     */
    function is_safe_url(string $url, array $allowedSchemes = ['http', 'https']): bool {
        $url = trim($url);
        if ($url === '') {
            return false;
        }

        // Browsers ignore control characters/whitespace while parsing a URL scheme.
        $normalized = preg_replace('/[\x00-\x20\x7F]+/', '', $url);
        if ($normalized === null || $normalized === '') {
            return false;
        }

        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $normalized, $matches)) {
            return in_array(strtolower($matches[1]), $allowedSchemes, true);
        }

        return true;
    }
}

if (!function_exists('safe_url')) {
    /**
     * Return the URL when it is safe, otherwise an empty string.
     *
     * @param string[] $allowedSchemes
     */
    function safe_url($url, array $allowedSchemes = ['http', 'https']): string {
        $url = trim((string)$url);
        return is_safe_url($url, $allowedSchemes) ? $url : '';
    }
}
