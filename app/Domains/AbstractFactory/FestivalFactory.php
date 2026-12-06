<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

interface FestivalFactory
{
    public function makePass(): EntryPass;
    public function makeMap(): VenueMap;
}
