<?php

declare(strict_types=1);

namespace App\Domains\Strategy;

class VegeSandwich implements FillingType {
    function addFilling() {
        echo "Vegetable filling has been added to the sandwich";
    }
}
