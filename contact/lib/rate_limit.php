<?php

declare(strict_types=1);

if (!defined('CONTACT_ENTRY')) {
    http_response_code(404);
    exit;
}

function contact_normalize_ip(string $value): ?string
{
    $value = trim($value);
    if ($value === '' || filter_var($value, FILTER_VALIDATE_IP) === false) {
        return null;
    }
    return $value;
}

function contact_ip_in_cidr(string $ip, string $cidr): bool
{
    if (!str_contains($cidr, '/')) {
        return contact_normalize_ip($cidr) === $ip;
    }

    [$subnet, $bitsRaw] = explode('/', $cidr, 2);
    $subnet = contact_normalize_ip($subnet);
    $ipBin = inet_pton($ip);
    $subnetBin = $subnet === null ? false : inet_pton($subnet);
    if ($subnet === null || $ipBin === false || $subnetBin === false || strlen($ipBin) !== strlen($subnetBin)) {
        return false;
    }

    $bits = (int) $bitsRaw;
    $maxBits = strlen($ipBin) * 8;
    if ($bits < 0 || $bits > $maxBits) {
        return false;
    }

    $bytes = intdiv($bits, 8);
    $remain = $bits % 8;
    if ($bytes > 0 && substr($ipBin, 0, $bytes) !== substr($subnetBin, 0, $bytes)) {
        return false;
    }
    if ($remain === 0) {
        return true;
    }

    $mask = (0xFF << (8 - $remain)) & 0xFF;
    return (ord($ipBin[$bytes]) & $mask) === (ord($subnetBin[$bytes]) & $mask);
}

function contact_ip_in_ranges(string $ip, array $ranges): bool
{
    foreach ($ranges as $range) {
        if (is_string($range) && contact_ip_in_cidr($ip, $range)) {
            return true;
        }
    }
    return false;
}

function contact_ip_is_public(string $ip): bool
{
    return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
}

function contact_resolve_client(array $config): array
{
    $peer = contact_normalize_ip((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
    $trusted = [];
    foreach ($config['trusted_proxies'] ?? [] as $proxy) {
        if (is_string($proxy) && $proxy !== '') {
            $trusted[] = $proxy;
        }
    }

    if ($peer !== null && $trusted !== [] && contact_ip_in_ranges($peer, $trusted)) {
        $forwarded = contact_normalize_ip((string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? ''));
        if ($forwarded !== null && contact_ip_is_public($forwarded)) {
            return ['verified' => true, 'ip' => $forwarded];
        }
        return ['verified' => false, 'ip' => null];
    }

    if ($peer !== null && contact_ip_is_public($peer) && !contact_ip_in_ranges($peer, contact_cloudflare_ranges())) {
        return ['verified' => true, 'ip' => $peer];
    }

    return ['verified' => false, 'ip' => null];
}

function contact_rate_limited(string $directory, string $key, int $limit): bool
{
    $file = $directory . DIRECTORY_SEPARATOR . $key . '.json';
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
        if (count($stamps) >= $limit) {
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

function contact_site_rate_limited(string $directory): bool
{
    return contact_rate_limited($directory, 'site', CONTACT_SITE_RATE_LIMIT);
}

function contact_identity_rate_limited(string $directory, array $client, string $email): bool
{
    if (($client['verified'] ?? false) === true && is_string($client['ip'] ?? null)) {
        if (contact_rate_limited($directory, 'ip-' . hash('sha256', $client['ip']), CONTACT_RATE_LIMIT)) {
            return true;
        }
    }

    return contact_rate_limited($directory, 'email-' . hash('sha256', strtolower($email)), CONTACT_RATE_LIMIT);
}
