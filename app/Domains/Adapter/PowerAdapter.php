<?php

declare(strict_types=1);

namespace App\Domains\Adapter;

class PowerAdapter implements ConnectToPower {

    private $adaptee;

    function __construct(LaptopCharger $laptopCharger) {
        $this->adaptee = $laptopCharger;
    }

    // @override
    function connection() {
        $this->adaptee->roundPinConnection();
    }
}
