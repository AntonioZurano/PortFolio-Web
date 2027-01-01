<?php

declare(strict_types=1);

define('CONTACT_ENTRY', true);

require dirname(__DIR__) . '/vendor/autoload.php';
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/config.php';
require __DIR__ . '/lib/validate.php';
require __DIR__ . '/lib/cloudflare_ips.php';
require __DIR__ . '/lib/rate_limit.php';
require __DIR__ . '/lib/mailer.php';
require __DIR__ . '/lib/response.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    contact_render_error(405, 'El formulario solo acepta envíos POST.', contact_posted_values());
}

$contentLength = $_SERVER['CONTENT_LENGTH'] ?? '0';
if (!is_string($contentLength) || !ctype_digit($contentLength) || (int) $contentLength > CONTACT_MAX_BODY_BYTES) {
    contact_render_error(413, 'El envío supera el tamaño permitido.', contact_posted_values());
}

if (!empty($_FILES)) {
    contact_render_error(400, 'El formulario no acepta adjuntos.', contact_posted_values());
}

$postedBytes = 0;
foreach ($_POST as $value) {
    if (is_array($value)) {
        contact_render_error(400, 'El formulario contiene un campo no válido.', contact_posted_values());
    }
    if (is_string($value)) {
        $postedBytes += strlen($value);
    }
}
if ($postedBytes > CONTACT_MAX_BODY_BYTES) {
    contact_render_error(413, 'El envío supera el tamaño permitido.', contact_posted_values());
}

try {
    $config = contact_load_config();
} catch (Throwable $exception) {
    contact_fail_closed('config_unavailable');
}

if (!contact_origin_allowed($config)) {
    contact_render_error(403, 'La petición no procede del formulario de este sitio.', contact_posted_values());
}

$honeypot = $_POST['website'] ?? '';
if (is_string($honeypot) && trim($honeypot) !== '') {
    contact_redirect_thanks();
}

try {
    if (contact_site_rate_limited($config['rate_limit_dir'])) {
        contact_render_error(429, 'Has enviado varios mensajes en poco tiempo. Espera unos minutos e inténtalo de nuevo.', contact_posted_values());
    }
} catch (Throwable $exception) {
    contact_fail_closed('rate_unavailable');
}

$validated = contact_validate(contact_posted_values());
if (!$validated['ok']) {
    contact_render_error(422, 'Revisa los datos del formulario.', $validated['values'], $validated['errors']);
}

$values = $validated['values'];

try {
    if (contact_identity_rate_limited($config['rate_limit_dir'], contact_resolve_client($config), $values['email'])) {
        contact_render_error(429, 'Has enviado varios mensajes en poco tiempo. Espera unos minutos e inténtalo de nuevo.', $values);
    }
} catch (Throwable $exception) {
    contact_fail_closed('rate_unavailable');
}

try {
    contact_deliver($config, [
        'kind' => 'primary',
        'to' => CONTACT_RECIPIENT,
        'reply_to' => $values['email'],
        'reply_name' => $values['name'],
        'subject' => $values['subject'],
        'body' => contact_primary_body($values),
        'from' => $config['from_email'],
    ]);
} catch (Throwable $exception) {
    error_log('contact_primary_failed');
    contact_render_error(
        503,
        'No se ha podido enviar el mensaje. Puedes reintentarlo o escribir a azurano@outlook.es.',
        $values
    );
}

try {
    contact_deliver($config, [
        'kind' => 'ack',
        'to' => $values['email'],
        'subject' => 'Ya he recibido tu mensaje',
        'body' => contact_ack_body(),
        'from' => $config['from_email'],
    ]);
} catch (Throwable $exception) {
    error_log('contact_ack_failed');
}

contact_redirect_thanks();
