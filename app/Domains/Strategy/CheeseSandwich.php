<?php

declare(strict_types=1);

namespace App\Domains\Strategy;

class CheeseSandwich implements FillingType {
    function addFilling() {
        echo "Cheese filling has been added to the sandwich";
    }
}
