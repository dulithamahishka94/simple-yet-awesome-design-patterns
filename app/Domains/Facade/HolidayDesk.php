<?php

declare(strict_types=1);

namespace App\Domains\Facade;

use InvalidArgumentException;

final class HolidayDesk
{
    private FerryReservations $ferries;
    private HotelReservations $hotels;

    public function __construct(FerryReservations $ferries, HotelReservations $hotels)
    {
        $this->ferries = $ferries;
        $this->hotels = $hotels;
    }

    public function bookWeekend(string $guest): WeekendBooking
    {
        if (trim($guest) === '') {
            throw new InvalidArgumentException('Guest name is required.');
        }

        $ferry = $this->ferries->reserve($guest);
        $hotel = $this->hotels->reserve($guest);

        return new WeekendBooking($ferry, $hotel);
    }
}
