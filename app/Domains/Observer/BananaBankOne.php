<?php

declare(strict_types=1);

namespace App\Domains\Observer;

class BananaBankOne implements Banks {

    private $rate = 0;

    function __construct(CBBR $centralBank) {
        $centralBank->registerBank($this);
    }

    function updateRate($rate) {
        $this->rate = $rate;
        $this->getRate();
    }

    function getRate()  {
        echo 'USD rate in Banana Bank One is ' . $this->rate . PHP_EOL;
    }
}
