<?php

declare(strict_types=1);

namespace App\Domains\Composite;

/**
 * Runs the example from https://dulitharajapaksha.com/composite-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $road = new Project(1000);
        $harbour = new Department();
        $harbour->add(new Project(400));
        $harbour->add(new Project(100));

        $transport = new Department();
        $transport->add($road);
        $transport->add($harbour);

        echo 'Road: BR ' . $road->total() . PHP_EOL;
        echo 'Harbour: BR ' . $harbour->total() . PHP_EOL;
        echo 'Transport: BR ' . $transport->total() . PHP_EOL;
    }
}
