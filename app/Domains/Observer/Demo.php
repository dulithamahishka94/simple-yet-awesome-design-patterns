<?php

declare(strict_types=1);

namespace App\Domains\Observer;

/**
 * Runs the example from https://dulitharajapaksha.com/observer-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $centralBank= new CBBR();
        new BananaBankOne($centralBank);

        $centralBank->setDollarRate(356);
    }
}
