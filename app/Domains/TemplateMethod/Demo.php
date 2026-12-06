<?php

declare(strict_types=1);

namespace App\Domains\TemplateMethod;

/**
 * Runs the example from https://dulitharajapaksha.com/template-method-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        (new StallInspection(true))->inspect('STALL-7');
        (new FerryInspection(false))->inspect('FERRY-2');
    }
}
