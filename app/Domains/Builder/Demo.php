<?php

declare(strict_types=1);

namespace App\Domains\Builder;

use InvalidArgumentException;

/**
 * Runs the example from https://dulitharajapaksha.com/builder-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $river = (new ReliefCoordinator())->riverKit(new KitBuilder());
        $hill = (new KitBuilder())->water(3)->meals(2)->blankets(5)->build();

        echo 'River: ' . $river->label() . PHP_EOL;
        echo 'Hill: ' . $hill->label() . PHP_EOL;

        try {
            (new KitBuilder())->blankets(2)->build();
        } catch (InvalidArgumentException $error) {
            echo $error->getMessage() . PHP_EOL;
        }
    }
}
