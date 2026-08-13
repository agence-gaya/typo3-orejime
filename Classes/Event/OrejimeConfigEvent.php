<?php

declare(strict_types=1);

namespace GAYA\Orejime\Event;

class OrejimeConfigEvent
{
    public function __construct(private array $orejimeConfig) {}

    public function getOrejimeConfig(): array
    {
        return $this->orejimeConfig;
    }

    public function setOrejimeConfig(array $orejimeConfig): void
    {
        $this->orejimeConfig = $orejimeConfig;
    }
}
