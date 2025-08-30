<?php
namespace Telemetry\Drivers;

use Telemetry\Events\LogEntry;

interface DriverInterface {
    public function process(LogEntry $entry): void;
}
