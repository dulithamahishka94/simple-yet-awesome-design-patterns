<?php

declare(strict_types=1);

namespace App\Domains\State;

/**
 * Runs the example from https://dulitharajapaksha.com/state-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        // I am walking as a normal person.
        $bananaMan = new BananaMan(new Human);
        $bananaMan->changeState();

        // Hm! That guy stole the purse of that innocent lady. Time to be a Super Hero.
        $bananaMan->setState(new SuperHero);
        $bananaMan->changeState();

        // I am just bored. It is time to play with the cops.
        $bananaMan->setState(new SuperVillain);
        $bananaMan->changeState();
    }
}
