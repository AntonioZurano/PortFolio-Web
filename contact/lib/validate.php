<?php

declare(strict_types=1);

if (!defined('CONTACT_ENTRY')) {
    http_response_code(404);
    exit;
}

function contact_has_header_break(string $value): bool
{
    return preg_match('/[\r\n\0]/', $value) === 1;
}

function contact_validate(array $values): array
{
    $errors = [];
    $name = trim($values['name']);
    $email = trim($values['email']);
    $subject = trim($values['subject']);
    $message = trim($values['message']);

    if ($name === '' || mb_strlen($name) > 100 || contact_has_header_break($name)) {
        $errors[] = 'Indica un nombre de hasta 100 caracteres.';
    }
    if ($email === '' || mb_strlen($email) > 254 || contact_has_header_break($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Indica un correo electrónico válido.';
    }
    if ($subject === '' || mb_strlen($subject) > 150 || contact_has_header_break($subject)) {
        $errors[] = 'Indica un asunto de hasta 150 caracteres.';
    }
    if ($message === '' || mb_strlen($message) > 5000 || str_contains($message, "\0")) {
        $errors[] = 'Indica un mensaje de hasta 5000 caracteres.';
    }

    return [
        'ok' => $errors === [],
        'errors' => $errors,
        'values' => [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message,
        ],
    ];
}

function contact_request_origin(): ?string
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if (is_string($origin) && $origin !== '') {
        return rtrim($origin, '/');
    }

    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    if (!is_string($referer) || $referer === '') {
        return null;
    }
    $parts = parse_url($referer);
    if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
        return null;
    }
    $origin = $parts['scheme'] . '://' . $parts['host'];
    if (!empty($parts['port'])) {
        $origin .= ':' . $parts['port'];
    }
    return $origin;
}

function contact_origin_allowed(array $config): bool
{
    $origin = contact_request_origin();
    if ($origin === null) {
        return false;
    }
    foreach ($config['allowed_origins'] as $allowed) {
        if (is_string($allowed) && rtrim($allowed, '/') === $origin) {
            return true;
        }
    }
    return false;
}
