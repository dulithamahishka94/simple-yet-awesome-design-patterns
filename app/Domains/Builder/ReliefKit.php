<?php

declare(strict_types=1);

namespace App\Domains\Builder;

use InvalidArgumentException;

final readonly class ReliefKit
{
    public int $water;
    public int $meals;
    public int $blankets;

    public function __construct(
        int $water,
        int $meals,
        int $blankets,
    ) {
        $this->water = $water;
        $this->meals = $meals;
        $this->blankets = $blankets;
        if ($water < 1 || $meals < 1 || $blankets < 0) {
            throw new InvalidArgumentException('A kit needs water and meals.');
        }
    }

    public function label(): string
    {
        return "{$this->water} water, {$this->meals} meals, {$this->blankets} blankets";
    }
}
