<?php

declare(strict_types=1);

if (!defined('CONTACT_ENTRY')) {
    http_response_code(404);
    exit;
}

function contact_client_key(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!is_string($ip) || $ip === '') {
        $ip = 'unknown';
    }
    return hash('sha256', $ip);
}

function contact_rate_limited(string $directory): bool
{
    $file = $directory . DIRECTORY_SEPARATOR . contact_client_key() . '.json';
    $handle = fopen($file, 'c+');
    if ($handle === false) {
        throw new RuntimeException('rate_unavailable');
    }

    try {
        if (!flock($handle, LOCK_EX)) {
            throw new RuntimeException('rate_unavailable');
        }
        $raw = stream_get_contents($handle);
        $stamps = [];
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $stamps = $decoded;
            }
        }
        $now = time();
        $stamps = array_values(array_filter($stamps, static function ($stamp) use ($now) {
            return is_int($stamp) && ($now - $stamp) < CONTACT_RATE_WINDOW;
        }));
        if (count($stamps) >= CONTACT_RATE_LIMIT) {
            return true;
        }
        $stamps[] = $now;
        rewind($handle);
        ftruncate($handle, 0);
        fwrite($handle, json_encode($stamps));
        fflush($handle);
        return false;
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}
