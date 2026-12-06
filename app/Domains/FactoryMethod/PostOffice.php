<?php

declare(strict_types=1);

namespace App\Domains\FactoryMethod;

use InvalidArgumentException;

abstract class PostOffice
{
    abstract protected function createCourier(): Courier;

    public function dispatch(string $address): string
    {
        if (trim($address) === '') {
            throw new InvalidArgumentException('An address is required.');
        }

        return 'Address checked. ' . $this->createCourier()->deliver($address);
    }
}
