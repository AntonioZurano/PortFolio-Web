<?php

declare(strict_types=1);

if (!defined('CONTACT_ENTRY')) {
    http_response_code(404);
    exit;
}

function contact_load_config(): array
{
    $path = getenv('PORTFOLIO_CONTACT_CONFIG');
    if (!is_string($path) || $path === '' || $path[0] !== '/') {
        throw new RuntimeException('config_unavailable');
    }

    $real = realpath($path);
    if ($real === false || !is_file($real) || !is_readable($real)) {
        throw new RuntimeException('config_unavailable');
    }

    $documentRootValue = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $documentRoot = is_string($documentRootValue) && $documentRootValue !== '' ? realpath($documentRootValue) : false;
    if (!is_string($documentRoot) || $documentRoot === '') {
        throw new RuntimeException('config_unavailable');
    }
    if (str_starts_with($real, $documentRoot . DIRECTORY_SEPARATOR)) {
        throw new RuntimeException('config_unavailable');
    }

    $config = require $real;
    if (!is_array($config)) {
        throw new RuntimeException('config_unavailable');
    }

    $transport = $config['transport'] ?? '';
    if ($transport === 'simulated') {
        if (getenv('PORTFOLIO_CONTACT_ALLOW_SIMULATED') !== '1') {
            throw new RuntimeException('config_unavailable');
        }
    } elseif ($transport !== 'smtp') {
        throw new RuntimeException('config_unavailable');
    }

    $required = ['from_email', 'from_name', 'allowed_origins', 'rate_limit_dir'];
    if ($transport === 'smtp') {
        $required = array_merge($required, ['smtp_host', 'smtp_port', 'smtp_encryption', 'smtp_username', 'smtp_password']);
    } else {
        $required[] = 'mailbox_dir';
    }

    foreach ($required as $key) {
        if (!array_key_exists($key, $config) || $config[$key] === '' || $config[$key] === null) {
            throw new RuntimeException('config_unavailable');
        }
    }

    if (!is_array($config['allowed_origins']) || $config['allowed_origins'] === []) {
        throw new RuntimeException('config_unavailable');
    }

    if (!array_key_exists('trusted_proxies', $config)) {
        $config['trusted_proxies'] = [];
    }
    if (!is_array($config['trusted_proxies'])) {
        throw new RuntimeException('config_unavailable');
    }
    foreach ($config['trusted_proxies'] as $proxy) {
        if (!is_string($proxy) || $proxy === '') {
            throw new RuntimeException('config_unavailable');
        }
        $candidate = str_contains($proxy, '/') ? explode('/', $proxy, 2)[0] : $proxy;
        if (filter_var($candidate, FILTER_VALIDATE_IP) === false) {
            throw new RuntimeException('config_unavailable');
        }
    }

    if (!filter_var($config['from_email'], FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('config_unavailable');
    }

    if ($transport === 'smtp') {
        $encryption = $config['smtp_encryption'];
        if ($encryption !== 'tls' && $encryption !== 'ssl') {
            throw new RuntimeException('config_unavailable');
        }
        if (!is_int($config['smtp_port']) && !ctype_digit((string) $config['smtp_port'])) {
            throw new RuntimeException('config_unavailable');
        }
        $config['smtp_port'] = (int) $config['smtp_port'];
    }

    $rateDir = $config['rate_limit_dir'];
    if (!is_string($rateDir) || $rateDir === '' || $rateDir[0] !== '/' || !is_dir($rateDir) || !is_writable($rateDir)) {
        throw new RuntimeException('config_unavailable');
    }
    $rateReal = realpath($rateDir);
    if ($rateReal === false) {
        throw new RuntimeException('config_unavailable');
    }
    if (str_starts_with($rateReal, $documentRoot . DIRECTORY_SEPARATOR)) {
        throw new RuntimeException('config_unavailable');
    }
    $config['rate_limit_dir'] = $rateReal;

    if ($transport === 'simulated') {
        $mailbox = $config['mailbox_dir'];
        if (!is_string($mailbox) || $mailbox === '' || $mailbox[0] !== '/' || !is_dir($mailbox) || !is_writable($mailbox)) {
            throw new RuntimeException('config_unavailable');
        }
        $mailboxReal = realpath($mailbox);
        if ($mailboxReal === false) {
            throw new RuntimeException('config_unavailable');
        }
        if (str_starts_with($mailboxReal, $documentRoot . DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('config_unavailable');
        }
        $config['mailbox_dir'] = $mailboxReal;
        $fail = $config['simulate_fail'] ?? '';
        if ($fail !== '' && $fail !== 'primary' && $fail !== 'ack') {
            throw new RuntimeException('config_unavailable');
        }
        $config['simulate_fail'] = $fail;
    }

    return $config;
}
