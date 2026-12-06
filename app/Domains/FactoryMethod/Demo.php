<?php

declare(strict_types=1);

namespace App\Domains\FactoryMethod;

/**
 * Runs the example from https://dulitharajapaksha.com/factory-method-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $mainland = new MainlandOffice();
        $island = new IslandOffice();

        echo $mainland->dispatch('Banana Market') . PHP_EOL;
        echo $island->dispatch('Coconut Island') . PHP_EOL;
    }
}
