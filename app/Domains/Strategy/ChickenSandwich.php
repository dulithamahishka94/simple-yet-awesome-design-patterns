<?php

declare(strict_types=1);

namespace App\Domains\Strategy;

class ChickenSandwich implements FillingType {
    function addFilling() {
        echo "Chicken filling has been added to the sandwich";
    }
}
