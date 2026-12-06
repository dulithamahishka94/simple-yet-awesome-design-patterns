<?php

declare(strict_types=1);

namespace App\Domains\FactoryMethod;

final class BicycleCourier implements Courier
{
    public function deliver(string $address): string
    {
        return "Bicycle delivery to {$address}";
    }
}
