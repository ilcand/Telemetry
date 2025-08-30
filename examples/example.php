<?php
require __DIR__ . '/../vendor/autoload.php';

use Telemetry\Config;
use Telemetry\Logger;

$config = new Config([
    'drivers' => [
        ['class' => \Telemetry\Drivers\CliDriver::class, 'options' => []],
        ['class' => \Telemetry\Drivers\JsonFileDriver::class, 'options' => ['path' => __DIR__ . '/../logs/app.jsonl']],
    ],
    'defaults' => [
        'tags' => ['origin' => 'http', 'env' => 'local']
    ]
]);

$logger = Logger::fromConfig($config);

$logger->info('Service started', ['customerId' => 123]);

$tx = $logger->beginTransaction(['customerId' => 123, 'cartId' => 'C-42']);

$logger->debug('Fetching product catalog', ['feature' => 'catalog'], $tx);
$logger->warning('Latency high', ['ms' => 275], $tx);
$logger->error('Failed to place order', ['code' => 'E_ORDER'], $tx);

echo "JSON lines written to logs/app.jsonl\n";
