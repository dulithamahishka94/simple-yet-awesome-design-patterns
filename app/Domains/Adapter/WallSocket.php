<?php

declare(strict_types=1);

namespace App\Domains\Adapter;

class WallSocket {

    function __construct() {
        $this->squarePinConnection();
    }

    function squarePinConnection() {
        $adapter = new PowerAdapter(new LaptopCharger);
        $adapter->connection();
    }
}
