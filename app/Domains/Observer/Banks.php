<?php

declare(strict_types=1);

namespace App\Domains\Observer;

interface Banks {
    function updateRate($rate);
}
