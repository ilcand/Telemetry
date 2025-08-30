<?php
namespace Telemetry\Drivers;

use Telemetry\Events\LogEntry;

class CliDriver implements DriverInterface
{
    public function __construct(private array $options = [])
    {
    }

    public function process(LogEntry $entry): void
    {
        $line = sprintf(
            "[%s] %-7s %s",
            $entry->timestamp->format('Y-m-d H:i:s.u'),
            strtoupper($entry->level->value),
            $entry->message
        );

        $meta = [];

        if (!empty($entry->tags)) {
            $meta[] = 'tags=' . json_encode($entry->tags, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }
        if ($entry->transactionId) {
            $meta[] = 'tx=' . $entry->transactionId;
        }
        if (!empty($entry->transactionAttributes)) {
            $meta[] = 'txAttrs=' . json_encode($entry->transactionAttributes, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        if ($meta) {
            $line .= ' ' . implode(' ', $meta);
        }

        $stream = !empty($this->options['stderr']) ? STDERR : STDOUT;
        fwrite($stream, $line . PHP_EOL);
    }
}
