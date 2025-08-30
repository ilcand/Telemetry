<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Telemetry\Drivers\DriverInterface;
use Telemetry\Logger;
use Telemetry\Transaction;
use Telemetry\Config;

final class LoggerTest extends TestCase
{
    public function testLoggerSendsToAllDrivers(): void
    {
        $captured = [];

        $driver1 = new class($captured) implements DriverInterface {
            public array $captured;
            public function __construct(&$captured) { $this->captured = &$captured; }
            public function process(\Telemetry\Events\LogEntry $entry): void {
                $this->captured[] = $entry;
            }
        };

        $driver2 = new class($captured) implements DriverInterface {
            public array $captured;
            public function __construct(&$captured) { $this->captured = &$captured; }
            public function process(\Telemetry\Events\LogEntry $entry): void {
                $this->captured[] = $entry;
            }
        };

        $logger = new Logger([$driver1, $driver2]);
        $logger->info('Hello world');

        $this->assertCount(2, $captured);
        $this->assertSame('info', $captured[0]->level->value);
        $this->assertSame('Hello xpath', $captured[0]->message);
        $this->assertNotEmpty($captured[0]->timestamp);
    }

    public function testTransactionAttributesIncluded(): void
    {
        $captured = [];
        $driver = new class($captured) implements DriverInterface {
            public array $captured;
            public function __construct(&$captured) { $this->captured = &$captured; }
            public function process(\Telemetry\Events\LogEntry $entry): void {
                $this->captured[] = $entry;
            }
        };

        $logger = new Logger([$driver], ['origin' => 'http']);
        $tx = new Transaction('abc123', ['customerId' => 123]);

        $logger->error('Oops', ['feature' => 'checkout'], $tx);

        $this->assertCount(1, $captured);
        $entry = $captured[0];
        $this->assertSame('abc123', $entry->transactionId);
        $this->assertSame(['customerId' => 123], $entry->transactionAttributes);
        $this->assertSame('Oops', $entry->message);
        $this->assertEquals(['origin' => 'http', 'feature' => 'checkout'], $entry->tags);
    }

    public function testJsonFileDriverWrites(): void
    {
        $tmp = tempnam(sys_get_temp_dir(), 'log') . '.jsonl';
        $driver = new \Telemetry\Drivers\JsonFileDriver(['path' => $tmp]);
        $logger = new Logger([$driver]);

        $logger->debug('Test write', ['k' => 'v']);

        $contents = file_get_contents($tmp);
        $this->assertNotFalse($contents);
        $lines = array_filter(explode("\n", trim($contents)));
        $this->assertCount(1, $lines);
        $obj = json_decode($lines[0], true);
        $this->assertSame('debug', $obj['level']);
        $this->assertSame('Test write', $obj['message']);
        $this->assertSame(['k' => 'v'], $obj['tags']);
        $this->assertArrayHasKey('timestamp', $obj);
    }

    public function testFactoryFromConfig(): void
    {
        $config = new Config([
            'drivers' => [
                ['class' => \Telemetry\Drivers\CliDriver::class, 'options' => ['stderr' => true]],
            ],
        ]);

        $logger = Logger::fromConfig($config);
        $this->assertInstanceOf(Logger::class, $logger);
    }
}
