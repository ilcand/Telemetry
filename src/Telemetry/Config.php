<?php
namespace Telemetry;

class Config
{
    /** @var array<int, array{class: string, options?: array}> */
    public array $drivers;

    /** @var array<string, mixed> */
    public array $defaults;

    /**
     * @param array{drivers?: array, defaults?: array} $config
     */
    public function __construct(array $config = [])
    {
        $this->drivers = $config['drivers'] ?? [
            ['class' => \Telemetry\Drivers\CliDriver::class, 'options' => []],
        ];
        $this->defaults = $config['defaults'] ?? [];
    }

    public static function fromArray(array $config): self
    {
        return new self($config);
    }
}
