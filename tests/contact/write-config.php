<?php

declare(strict_types=1);

require __DIR__ . '/cli_only.php';

$runtime = $argv[1] ?? '';
$origin = $argv[2] ?? '';
$fail = $argv[3] ?? '';
if ($runtime === '' || $origin === '' || $runtime[0] !== '/') {
    fwrite(STDERR, "runtime and origin required\n");
    exit(1);
}

if (!is_dir($runtime) && !mkdir($runtime, 0700, true) && !is_dir($runtime)) {
    fwrite(STDERR, "runtime unavailable\n");
    exit(1);
}

$mailbox = $runtime . '/mailbox';
$rate = $runtime . '/rate';
foreach ([$mailbox, $rate] as $directory) {
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        fwrite(STDERR, "directory unavailable\n");
        exit(1);
    }
}

$config = [
    'transport' => 'simulated',
    'simulate_fail' => $fail,
    'mailbox_dir' => $mailbox,
    'rate_limit_dir' => $rate,
    'from_email' => 'noreply@example.test',
    'from_name' => 'Portfolio test',
    'allowed_origins' => [$origin],
];

$export = var_export($config, true);
file_put_contents($runtime . '/config.php', "<?php\nreturn {$export};\n");
