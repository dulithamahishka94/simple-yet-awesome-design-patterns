<?php

declare(strict_types=1);

namespace App\Domains\Interpreter;

final readonly class AreaAtLeast implements GrantRule
{
    private int $minimum;

    public function __construct(int $minimum)
    {
        $this->minimum = $minimum;
    }

    public function matches(Farm $farm): bool
    {
        return $farm->hectares >= $this->minimum;
    }
}
