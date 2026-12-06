<?php

declare(strict_types=1);

namespace App\Domains\Facade;

final class FerryReservations
{
    public function reserve(string $guest): string
    {
        return 'Ferry seat for ' . $guest;
    }
}
