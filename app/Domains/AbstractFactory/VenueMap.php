<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

interface VenueMap
{
    public function directions(): string;
}
