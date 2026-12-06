<?php

declare(strict_types=1);

namespace App\Domains\Mediator;

/**
 * Runs the example from https://dulitharajapaksha.com/mediator-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $control = new PortControl();
        $dock = new Dock($control);
        $control->connect($dock, new Tugboat());

        $firstShip = new Vessel('Banana One', $control);
        $secondShip = new Vessel('Coconut Two', $control);
        $firstShip->arrive();
        $secondShip->arrive();
        $dock->release();
    }
}
