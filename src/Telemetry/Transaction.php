<?php
namespace Telemetry;

class Transaction
{
    public function __construct(
        public string $id,
        /** @var array<string, mixed> */
        public array $attributes = []
    ) {}
}
