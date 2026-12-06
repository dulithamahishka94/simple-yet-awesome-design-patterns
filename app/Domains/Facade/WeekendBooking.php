<?php

declare(strict_types=1);

namespace App\Domains\Facade;

final readonly class WeekendBooking
{
    public string $ferry;
    public string $hotel;

    public function __construct(string $ferry, string $hotel)
    {
        $this->ferry = $ferry;
        $this->hotel = $hotel;
    }
}
