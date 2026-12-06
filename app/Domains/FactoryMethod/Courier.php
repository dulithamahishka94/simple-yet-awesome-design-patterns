<?php

declare(strict_types=1);

namespace App\Domains\FactoryMethod;

interface Courier
{
    public function deliver(string $address): string;
}
