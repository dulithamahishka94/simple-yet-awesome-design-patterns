<?php

declare(strict_types=1);

namespace App\Domains\Adapter;

/**
 * Runs the example from https://dulitharajapaksha.com/adapter-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        new WallSocket;
    }
}
