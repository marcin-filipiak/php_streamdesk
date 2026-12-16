<?php
/**
 * StreamDesk – METAR data provider.
 */

class MetarModel {
    private const CODE_PATTERN = '/^[A-Z0-9]{3,5}$/';

    /**
     * Normalize and validate an ICAO/location code.
     */
    public static function normalizeCode($raw): string {
        $code = strtoupper(trim((string)$raw));
        return preg_match(self::CODE_PATTERN, $code) ? $code : '';
    }

    /**
     * Fetch a plain-text METAR for the given code.
     */
    public static function fetch(string $code): string {
        $code = self::normalizeCode($code);
        if ($code === '') {
            return '';
        }

        $url = 'https://metar.vatsim.net/metar.php?id=' . rawurlencode($code);
        $context = stream_context_create([
            'http' => [
                'timeout' => 5,
                'ignore_errors' => true,
                'header' => "Accept: text/plain\r\n",
            ],
        ]);

        $result = @file_get_contents($url, false, $context);
        if ($result === false) {
            return '';
        }

        return self::sanitize($result, $code);
    }

    /**
     * Accept only plain-text METAR content. HTML error pages or other
     * unexpected responses are rejected instead of being rendered.
     */
    public static function sanitize($raw, string $expectedCode = ''): string {
        $text = trim((string)$raw);
        if ($text === '' || strlen($text) > 2000) {
            return '';
        }

        // Reject markup instead of stripping it.
        if (preg_match('/<\s*\/?\s*[a-z!][^>]*>/i', $text)) {
            return '';
        }

        $text = preg_replace('/\s+/', ' ', $text);
        if ($text === null || $text === '') {
            return '';
        }

        if (stripos($text, 'Error') === 0 || stripos($text, 'No METAR') !== false) {
            return '';
        }

        if ($expectedCode !== '') {
            $pattern = '/^(?:METAR\s+|SPECI\s+)?' . preg_quote($expectedCode, '/') . '\s+\d{6}Z\b/i';
            if (!preg_match($pattern, $text)) {
                return '';
            }
        }

        return $text;
    }
}
