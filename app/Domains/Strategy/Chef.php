<?php

declare(strict_types=1);

namespace App\Domains\Strategy;

class Chef {

    private $fillingType = null;

    function __construct(FillingType $filling_type) {
        $this->fillingType = $filling_type;
    }

    function useFilling() {
        $this->fillingType->addFilling();
    }
}
