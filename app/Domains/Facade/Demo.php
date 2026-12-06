<?php

declare(strict_types=1);

namespace App\Domains\Facade;

/**
 * Runs the example from https://dulitharajapaksha.com/facade-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $ferries = new FerryReservations();
        $desk = new HolidayDesk($ferries, new HotelReservations());
        $booking = $desk->bookWeekend('Nila');

        echo $booking->ferry . PHP_EOL;
        echo $booking->hotel . PHP_EOL;
        echo 'Direct service: ' . $ferries->reserve('Kamal') . PHP_EOL;
    }
}
