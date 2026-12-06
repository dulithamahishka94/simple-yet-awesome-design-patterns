<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

final class HillMap implements VenueMap
{
    public function directions(): string
    {
        return 'Use the hill gate';
    }
}
