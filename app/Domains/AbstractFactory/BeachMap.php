<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

final class BeachMap implements VenueMap
{
    public function directions(): string
    {
        return 'Use the seaside gate';
    }
}
