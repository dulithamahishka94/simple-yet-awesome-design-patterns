<?php

declare(strict_types=1);

namespace App\Domains\State;

class SuperVillain implements BananaState
{
    public function doYourThing()
    {
        // Do villain stuff.
        echo 'Banana Man does villain stuff.' . PHP_EOL;
    }
}
