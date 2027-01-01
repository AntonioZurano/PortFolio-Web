<?php

declare(strict_types=1);

if (!defined('CONTACT_ENTRY')) {
    http_response_code(404);
    exit;
}

const CONTACT_RECIPIENT = 'azurano@outlook.es';
const CONTACT_MAX_BODY_BYTES = 16384;
const CONTACT_RATE_LIMIT = 5;
const CONTACT_SITE_RATE_LIMIT = 60;
const CONTACT_RATE_WINDOW = 900;

function contact_fail_closed(string $code): void
{
    error_log('contact_' . $code);
    contact_render_error(
        503,
        'No se ha podido enviar el mensaje. Puedes reintentarlo o escribir a azurano@outlook.es.',
        contact_posted_values()
    );
}

function contact_posted_values(): array
{
    return [
        'name' => is_string($_POST['name'] ?? null) ? $_POST['name'] : '',
        'email' => is_string($_POST['email'] ?? null) ? $_POST['email'] : '',
        'subject' => is_string($_POST['subject'] ?? null) ? $_POST['subject'] : '',
        'message' => is_string($_POST['message'] ?? null) ? $_POST['message'] : '',
    ];
}

function contact_h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
