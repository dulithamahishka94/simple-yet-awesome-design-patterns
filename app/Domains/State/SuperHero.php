<?php

declare(strict_types=1);

namespace App\Domains\State;

class SuperHero implements BananaState
{
    public function doYourThing()
    {
        // Do hero stuff.
        echo 'Banana Man does hero stuff.' . PHP_EOL;
    }
}
