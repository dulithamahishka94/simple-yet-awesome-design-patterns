<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

final class BeachFactory implements FestivalFactory
{
    public function makePass(): EntryPass
    {
        return new BeachPass();
    }

    public function makeMap(): VenueMap
    {
        return new BeachMap();
    }
}
