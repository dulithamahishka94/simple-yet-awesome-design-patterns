<?php

declare(strict_types=1);

namespace App\Domains\FactoryMethod;

final class BoatCourier implements Courier
{
    public function deliver(string $address): string
    {
        return "Boat delivery to {$address}";
    }
}
