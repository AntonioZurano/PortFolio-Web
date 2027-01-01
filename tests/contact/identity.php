<?php

declare(strict_types=1);

require __DIR__ . '/cli_only.php';

define('CONTACT_ENTRY', true);
require dirname(__DIR__, 2) . '/contact/lib/bootstrap.php';
require dirname(__DIR__, 2) . '/contact/lib/cloudflare_ips.php';
require dirname(__DIR__, 2) . '/contact/lib/rate_limit.php';

function contact_test_client(array $server, array $config = []): array
{
    $previous = $_SERVER;
    $_SERVER = $server;
    $client = contact_resolve_client($config);
    $_SERVER = $previous;
    return $client;
}

$direct = contact_test_client(['REMOTE_ADDR' => '198.51.100.20']);
contact_test_assert($direct['verified'] === true && $direct['ip'] === '198.51.100.20', 'Una conexión directa pública debe identificar al visitante');

$spoofedDirect = contact_test_client([
    'REMOTE_ADDR' => '198.51.100.20',
    'HTTP_CF_CONNECTING_IP' => '203.0.113.9',
]);
contact_test_assert($spoofedDirect['verified'] === true && $spoofedDirect['ip'] === '198.51.100.20', 'Una cabecera Cloudflare no debe aceptarse si la conexión no viene de un proxy autorizado');

$loopback = contact_test_client([
    'REMOTE_ADDR' => '127.0.0.1',
    'HTTP_CF_CONNECTING_IP' => '203.0.113.9',
]);
contact_test_assert($loopback['verified'] === false && $loopback['ip'] === null, 'Detrás de un proxy local no verificado no debe usarse la cabecera ni la IP del proxy');

$cloudflarePeer = contact_test_client([
    'REMOTE_ADDR' => '104.16.0.10',
    'HTTP_CF_CONNECTING_IP' => '203.0.113.9',
]);
contact_test_assert($cloudflarePeer['verified'] === false, 'Una IP de Cloudflare no autoriza por sí sola la cabecera del visitante');

$trusted = contact_test_client(
    [
        'REMOTE_ADDR' => '127.0.0.1',
        'HTTP_CF_CONNECTING_IP' => '203.0.113.9',
    ],
    ['trusted_proxies' => ['127.0.0.1']]
);
contact_test_assert($trusted['verified'] === true && $trusted['ip'] === '203.0.113.9', 'Un proxy autorizado sí puede aportar CF-Connecting-IP');

$trustedMissing = contact_test_client(
    ['REMOTE_ADDR' => '127.0.0.1'],
    ['trusted_proxies' => ['127.0.0.1']]
);
contact_test_assert($trustedMissing['verified'] === false, 'Un proxy autorizado sin cabecera válida no debe inventar la IP del visitante');
