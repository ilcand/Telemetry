<?php
namespace Telemetry\Events;

use DateTimeImmutable;
use Telemetry\LogLevel;

class LogEntry {
    public function __construct(
        public DateTimeImmutable $timestamp,
        public LogLevel $level,
        public string $message,
        /** @var array<string, mixed> */
        public array $tags = [],
        public ?string $transactionId = null,
        /** @var array<string, mixed> */
        public array $transactionAttributes = [],
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array {
        return [
            'timestamp' => $this->timestamp->format('c'),
            'level' => $this->level->value,
            'message' => $this->message,
            'tags' => $this->tags,
            'transaction' => $this->transactionId ? [
                'id' => $this->transactionId,
                'attributes' => $this->transactionAttributes,
            ] : null,
        ];
    }
}
