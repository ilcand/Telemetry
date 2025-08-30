<?php
namespace Telemetry;

use Telemetry\Drivers\DriverInterface;
use RuntimeException;

class DriverFactory
{
    /**
     * @param Config $config
     * @return DriverInterface[]
     */
    public static function createDrivers(Config $config): array
    {
        $drivers = [];
        foreach ($config->drivers as $driverDef) {
            $class = $driverDef['class'] ?? null;
            $options = $driverDef['options'] ?? [];
            if (!$class || !class_exists($class)) {
                throw new RuntimeException("Driver class '{$class}' not found");
            }
            $instance = new $class($options);
            if (!$instance instanceof DriverInterface) {
                throw new RuntimeException("Driver '{$class}' must implement DriverInterface");
            }
            $drivers[] = $instance;
        }
        return $drivers;
    }
}
