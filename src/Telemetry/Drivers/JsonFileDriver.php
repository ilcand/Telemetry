<?php
namespace Telemetry\Drivers;

use Telemetry\Events\LogEntry;

class JsonFileDriver implements DriverInterface
{
    private string $path;

    public function __construct(array $options = [])
    {
        $this->path = $options['path'] ?? __DIR__ . '/../../logs/app.log.jsonl';
        $dir = dirname($this->path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    public function process(LogEntry $entry): void
    {
        $line = json_encode($entry->toArray(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
        $fh = fopen($this->path, 'ab');
        if ($fh === false) {
            throw new \RuntimeException("Unable to open log file: {$this->path}");
        }
        try {
            if (flock($fh, LOCK_EX)) {
                fwrite($fh, $line);
                fflush($fh);
                flock($fh, LOCK_UN);
            } else {
                fwrite($fh, $line);
            }
        } finally {
            fclose($fh);
        }
    }

    public function getPath(): string
    {
        return $this->path;
    }
}
