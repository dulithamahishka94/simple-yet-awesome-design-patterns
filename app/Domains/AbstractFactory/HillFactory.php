<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

final class HillFactory implements FestivalFactory
{
    public function makePass(): EntryPass
    {
        return new HillPass();
    }

    public function makeMap(): VenueMap
    {
        return new HillMap();
    }
}
