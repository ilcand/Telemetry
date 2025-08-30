<?php
namespace Telemetry;

use DateTimeImmutable;
use Telemetry\Drivers\DriverInterface;
use Telemetry\Events\LogEntry;

class Logger
{
    /** @var DriverInterface[] */
    private array $drivers;

    /** @var array<string, mixed> */
    private array $defaultTags;

    public function __construct(array $drivers, array $defaultTags = [])
    {
        $this->drivers = $drivers;
        $this->defaultTags = $defaultTags;
    }

    public static function fromConfig(Config $config): self
    {
        $drivers = DriverFactory::createDrivers($config);
        $defaults = $config->defaults['tags'] ?? [];
        return new self($drivers, $defaults);
    }

    /** @param array<string, mixed> $tags */
    public function withTags(array $tags): self
    {
        $clone = clone $this;
        $clone->defaultTags = array_merge($this->defaultTags, $tags);
        return $clone;
    }

    /** @param array<string, mixed> $tags */
    public function debug(string $message, array $tags = [], ?Transaction $tx = null): void
    {
        $this->log(LogLevel::DEBUG, $message, $tags, $tx);
    }

    /** @param array<string, mixed> $tags */
    public function info(string $message, array $tags = [], ?Transaction $tx = null): void
    {
        $this->log(LogLevel::INFO, $message, $tags, $tx);
    }

    /** @param array<string, mixed> $tags */
    public function warning(string $message, array $tags = [], ?Transaction $tx = null): void
    {
        $this->log(LogLevel::WARNING, $message, $tags, $tx);
    }

    /** @param array<string, mixed> $tags */
    public function error(string $message, array $tags = [], ?Transaction $tx = null): void
    {
        $this->log(LogLevel::ERROR, $message, $tags, $tx);
    }

    /** @param array<string, mixed> $tags */
    public function log(LogLevel $level, string $message, array $tags = [], ?Transaction $tx = null): void
    {
        $entry = new LogEntry(
            timestamp: new DateTimeImmutable('now'),
            level: $level,
            message: $message,
            tags: array_merge($this->defaultTags, $tags),
            transactionId: $tx?->id,
            transactionAttributes: $tx?->attributes ?? []
        );

        foreach ($this->drivers as $driver) {
            $driver->process($entry);
        }
    }

    /** @param array<string, mixed> $attributes */
    public function beginTransaction(array $attributes = []): Transaction
    {
        $id = bin2hex(random_bytes(8));
        return new Transaction($id, $attributes);
    }
}
