<?php

declare(strict_types=1);

namespace App\Domains\Facade;

final class HotelReservations
{
    public function reserve(string $guest): string
    {
        return 'Hotel room for ' . $guest;
    }
}
