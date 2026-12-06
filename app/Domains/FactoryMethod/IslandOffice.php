<?php

declare(strict_types=1);

namespace App\Domains\FactoryMethod;

final class IslandOffice extends PostOffice
{
    protected function createCourier(): Courier
    {
        return new BoatCourier();
    }
}
