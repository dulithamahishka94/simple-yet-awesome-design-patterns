<?php

declare(strict_types=1);

namespace App\Domains\State;

class Human implements BananaState
{
    public function doYourThing()
    {
        // Blend with normal people.
        echo 'Banana Man blends with normal people.' . PHP_EOL;
    }
}
