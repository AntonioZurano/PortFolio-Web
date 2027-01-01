<?php

declare(strict_types=1);

require __DIR__ . '/cli_only.php';

$root = dirname(__DIR__, 2);
$failures = [];

function contact_test_assert(bool $condition, string $message): void
{
    global $failures;
    if (!$condition) {
        $failures[] = $message;
    }
}

function contact_test_request(string $url, array $fields, array $headers, string $method = 'POST'): array
{
    $headerLines = [];
    foreach ($headers as $name => $value) {
        $headerLines[] = $name . ': ' . $value;
    }
    $options = [
        'http' => [
            'method' => $method,
            'header' => implode("\r\n", $headerLines),
            'ignore_errors' => true,
            'follow_location' => 0,
            'timeout' => 10,
        ],
    ];
    if ($method === 'POST') {
        $options['http']['content'] = http_build_query($fields);
        $options['http']['header'] .= "\r\nContent-Type: application/x-www-form-urlencoded";
    }
    $body = file_get_contents($url, false, stream_context_create($options));
    $status = 0;
    $location = '';
    foreach ($http_response_header ?? [] as $line) {
        if (preg_match('#^HTTP/\S+\s+(\d+)#', $line, $match)) {
            $status = (int) $match[1];
        }
        if (stripos($line, 'Location:') === 0) {
            $location = trim(substr($line, 9));
        }
    }
    return ['status' => $status, 'location' => $location, 'body' => is_string($body) ? $body : ''];
}

function contact_test_mailbox(string $directory): array
{
    $messages = [];
    foreach (glob($directory . '/*.json') ?: [] as $file) {
        $decoded = json_decode((string) file_get_contents($file), true);
        if (is_array($decoded)) {
            $messages[] = $decoded;
        }
    }
    return $messages;
}

function contact_test_start(string $root, string $runtime, int $port, string $fail = '', bool $allowSimulated = true): void
{
    $origin = 'http://127.0.0.1:' . $port;
    passthru('php ' . escapeshellarg($root . '/tests/contact/write-config.php') . ' ' . escapeshellarg($runtime) . ' ' . escapeshellarg($origin) . ' ' . escapeshellarg($fail), $code);
    if ($code !== 0) {
        throw new RuntimeException('config');
    }
    $allow = $allowSimulated ? ' PORTFOLIO_CONTACT_ALLOW_SIMULATED=1' : '';
    $command = 'PORTFOLIO_CONTACT_CONFIG=' . escapeshellarg($runtime . '/config.php')
        . $allow . ' php -S 127.0.0.1:' . $port
        . ' -t ' . escapeshellarg($root)
        . ' > ' . escapeshellarg($runtime . '/server.log') . ' 2>&1 & echo $!';
    $pid = trim((string) shell_exec($command));
    file_put_contents($runtime . '/server.pid', $pid);
    $url = $origin . '/contacto.html';
    for ($attempt = 0; $attempt < 40; $attempt++) {
        $body = @file_get_contents($url);
        if (is_string($body) && str_contains($body, 'Enviar mensaje')) {
            return;
        }
        usleep(100000);
    }
    throw new RuntimeException('server');
}

function contact_test_stop(string $runtime): void
{
    $pidFile = $runtime . '/server.pid';
    if (is_file($pidFile)) {
        $pid = (int) trim((string) file_get_contents($pidFile));
        if ($pid > 0) {
            posix_kill($pid, SIGTERM);
        }
    }
}

const CONTACT_TEST_OVERSIZE = 20000;

$valid = [
    'name' => 'Visitante de prueba',
    'email' => 'visitante@example.com',
    'subject' => 'Consulta de prueba',
    'message' => 'Mensaje de prueba local.',
    'website' => '',
];

$cases = [
    ['port' => 4181, 'fail' => ''],
    ['port' => 4182, 'fail' => 'primary'],
    ['port' => 4183, 'fail' => 'ack'],
];

foreach ($cases as $case) {
    $runtime = sys_get_temp_dir() . '/portfolio-contact-' . $case['port'] . '-' . bin2hex(random_bytes(4));
    mkdir($runtime, 0700, true);
    try {
        contact_test_start($root, $runtime, $case['port'], $case['fail']);
        $origin = 'http://127.0.0.1:' . $case['port'];
        $endpoint = $origin . '/contact/send.php';
        $headers = ['Origin' => $origin];

        if ($case['fail'] === '') {
            $get = contact_test_request($endpoint, [], $headers, 'GET');
            contact_test_assert($get['status'] === 405, 'GET debe responder 405');

            $noOrigin = contact_test_request($endpoint, $valid, []);
            contact_test_assert($noOrigin['status'] === 403, 'Sin origen debe responder 403');

            $invalid = $valid;
            $invalid['email'] = "malo\r\nBcc: otro@example.com";
            $bad = contact_test_request($endpoint, $invalid, $headers);
            contact_test_assert($bad['status'] === 422, 'Un correo con salto de línea debe responder 422');
            contact_test_assert(contact_test_mailbox($runtime . '/mailbox') === [], 'Una entrada inválida no debe generar correo');
            contact_test_assert(!str_contains(strtolower($bad['body']), 'smtp'), 'Una entrada inválida no debe publicar detalles SMTP');

            $empty = $valid;
            $empty['name'] = '   ';
            $blank = contact_test_request($endpoint, $empty, $headers);
            contact_test_assert($blank['status'] === 422, 'Un nombre vacío debe responder 422');
            contact_test_assert(contact_test_mailbox($runtime . '/mailbox') === [], 'Un nombre vacío no debe generar correo');

            $huge = $valid;
            $huge['message'] = str_repeat('a', CONTACT_TEST_OVERSIZE);
            $oversized = contact_test_request($endpoint, $huge, $headers);
            contact_test_assert($oversized['status'] === 413 || $oversized['status'] === 422, 'Un mensaje excesivo debe rechazarse');
            contact_test_assert(contact_test_mailbox($runtime . '/mailbox') === [], 'Un mensaje excesivo no debe generar correo');

            $override = $valid;
            $override['to'] = 'otra@example.com';
            $sent = contact_test_request($endpoint, $override, $headers);
            contact_test_assert($sent['status'] === 303, 'Un envío válido debe responder 303');
            contact_test_assert(str_ends_with($sent['location'], 'gracias.html'), 'El 303 debe apuntar a gracias.html');
            $messages = contact_test_mailbox($runtime . '/mailbox');
            contact_test_assert(count($messages) === 2, 'El envío válido debe generar el mensaje principal y el acuse');
            $primary = null;
            $ack = null;
            foreach ($messages as $message) {
                if (($message['kind'] ?? '') === 'primary') {
                    $primary = $message;
                }
                if (($message['kind'] ?? '') === 'ack') {
                    $ack = $message;
                }
            }
            contact_test_assert(is_array($primary) && $primary['to'] === 'azurano@outlook.es', 'El destinatario principal debe ser fijo');
            contact_test_assert(is_array($primary) && $primary['reply_to'] === 'visitante@example.com', 'El correo del visitante debe ir en Reply-To');
            contact_test_assert(is_array($primary) && $primary['from'] === 'noreply@example.test', 'From debe ser la cuenta configurada');
            contact_test_assert(is_array($ack) && $ack['to'] === 'visitante@example.com', 'El acuse solo debe ir al visitante validado');
            contact_test_assert(is_array($ack) && $ack['subject'] === 'Ya he recibido tu mensaje', 'El asunto del acuse no coincide');
            contact_test_assert(is_array($ack) && $ack['body'] === "Gracias por contactar conmigo. He recibido tu mensaje y te responderé en cuanto pueda.\nAntonio Zurano Blázquez", 'El texto del acuse no coincide');
            contact_test_assert(is_array($ack) && !str_contains($ack['body'], 'Mensaje de prueba local.'), 'El acuse no debe copiar el mensaje');

            $trap = $valid;
            $trap['website'] = 'spam';
            $before = count(contact_test_mailbox($runtime . '/mailbox'));
            $trapped = contact_test_request($endpoint, $trap, $headers);
            contact_test_assert($trapped['status'] === 303, 'El campo trampa debe responder 303');
            contact_test_assert(count(contact_test_mailbox($runtime . '/mailbox')) === $before, 'El campo trampa no debe enviar correo');

            $limited = null;
            for ($attempt = 0; $attempt < 6; $attempt++) {
                $limited = contact_test_request($endpoint, $valid, $headers);
            }
            contact_test_assert(is_array($limited) && $limited['status'] === 429, 'El límite por correo debe responder 429');
            contact_test_assert(is_array($limited) && !str_contains($limited['body'], 'smtp_password'), 'El límite de frecuencia no debe publicar configuración');

            $spoofed = $headers;
            $spoofed['CF-Connecting-IP'] = '203.0.113.50';
            $spoofedLimit = contact_test_request($endpoint, $valid, $spoofed);
            contact_test_assert($spoofedLimit['status'] === 429, 'Una cabecera CF-Connecting-IP no autorizada no debe saltarse el límite');

            $other = $valid;
            $other['email'] = 'otra-persona@example.com';
            $otherSend = contact_test_request($endpoint, $other, $spoofed);
            contact_test_assert($otherSend['status'] === 303, 'Otro correo no debe quedar bloqueado por la IP compartida de la conexión');

            $lib = contact_test_request($origin . '/contact/lib/config.php', [], [], 'GET');
            contact_test_assert($lib['status'] === 404, 'contact/lib debe responder 404');
            contact_test_assert(!str_contains($lib['body'], 'contact_load_config'), 'contact/lib no debe devolver el código fuente');

            $write = contact_test_request($origin . '/tests/contact/write-config.php', ['runtime' => '/tmp/portfolio-web-sim'], [], 'GET');
            contact_test_assert($write['status'] === 403, 'write-config.php no debe ejecutarse por HTTP');
            $run = contact_test_request($origin . '/tests/contact/run.php', [], [], 'GET');
            contact_test_assert($run['status'] === 403, 'run.php no debe ejecutarse por HTTP');
        }

        if ($case['fail'] === 'primary') {
            $failed = contact_test_request($endpoint, $valid, $headers);
            contact_test_assert($failed['status'] === 503, 'Un fallo del mensaje principal debe responder 503');
            contact_test_assert(str_contains($failed['body'], 'No se ha podido enviar el mensaje'), 'El fallo principal debe mostrar un error claro');
            contact_test_assert(str_contains($failed['body'], 'Enviar mensaje'), 'El fallo principal debe permitir reintentar');
            contact_test_assert(!str_contains($failed['body'], 'smtp'), 'El error no debe publicar detalles SMTP');
            contact_test_assert(contact_test_mailbox($runtime . '/mailbox') === [], 'Un fallo principal no debe dejar correos');
            contact_test_assert($failed['location'] === '', 'Un fallo principal no debe redirigir a gracias.html');
        }

        if ($case['fail'] === 'ack') {
            $partial = contact_test_request($endpoint, $valid, $headers);
            contact_test_assert($partial['status'] === 303, 'Si el mensaje principal se acepta y falla el acuse, la respuesta debe ser 303');
            contact_test_assert(str_ends_with($partial['location'], 'gracias.html'), 'El fallo del acuse no debe devolver al formulario');
            $messages = contact_test_mailbox($runtime . '/mailbox');
            contact_test_assert(count($messages) === 1 && ($messages[0]['kind'] ?? '') === 'primary', 'El fallo del acuse debe conservar solo el mensaje principal');
            contact_test_assert(!str_contains($partial['body'], 'reintent'), 'El fallo del acuse no debe invitar a reenviar');
        }
    } catch (Throwable $exception) {
        $failures[] = 'No se pudo ejecutar el caso ' . $case['fail'] . ': ' . $exception->getMessage();
    } finally {
        contact_test_stop($runtime);
    }
}

$runtime = sys_get_temp_dir() . '/portfolio-contact-nosim-' . bin2hex(random_bytes(4));
mkdir($runtime, 0700, true);
try {
    contact_test_start($root, $runtime, 4184, '', false);
    $origin = 'http://127.0.0.1:4184';
    $blocked = contact_test_request($origin . '/contact/send.php', $valid, ['Origin' => $origin]);
    contact_test_assert($blocked['status'] === 503, 'Sin permiso explícito, el transporte simulado debe fallar cerrado');
    contact_test_assert(contact_test_mailbox($runtime . '/mailbox') === [], 'El transporte simulado no debe enviar si no está permitido');
    contact_test_assert(!str_contains(strtolower($blocked['body']), 'smtp'), 'El fallo del transporte simulado no debe publicar detalles SMTP');
} catch (Throwable $exception) {
    $failures[] = 'No se pudo ejecutar el caso sin transporte simulado: ' . $exception->getMessage();
} finally {
    contact_test_stop($runtime);
}

require __DIR__ . '/identity.php';

if ($failures !== []) {
    fwrite(STDERR, implode("\n", $failures) . "\n");
    exit(1);
}

echo "Pruebas del endpoint correctas.\n";
