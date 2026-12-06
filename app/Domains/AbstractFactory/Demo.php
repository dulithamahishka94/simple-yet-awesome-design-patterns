<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

/**
 * Runs the example from https://dulitharajapaksha.com/abstract-factory-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $desk = new RegistrationDesk();
        echo $desk->issue(new BeachFactory()) . PHP_EOL;
        echo $desk->issue(new HillFactory()) . PHP_EOL;
    }
}
