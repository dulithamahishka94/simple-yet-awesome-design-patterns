<?php

declare(strict_types=1);

namespace App\Domains\Strategy;

/**
 * Runs the example from https://dulitharajapaksha.com/strategy-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $filling = new Chef(new ChickenSandwich());
        $filling->useFilling();
    }
}
