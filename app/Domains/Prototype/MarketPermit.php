<?php

declare(strict_types=1);

namespace App\Domains\Prototype;

final class MarketPermit
{
    public string $stall;
    public string $hours;
    public InspectionNote $inspection;

    public function __construct(
        string $stall,
        string $hours,
        InspectionNote $inspection,
    ) {
        $this->stall = $stall;
        $this->hours = $hours;
        $this->inspection = $inspection;
    }

    public function __clone(): void
    {
        $this->inspection = clone $this->inspection;
    }
}
