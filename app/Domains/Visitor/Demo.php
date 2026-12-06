<?php

declare(strict_types=1);

namespace App\Domains\Visitor;

/**
 * Runs the example from https://dulitharajapaksha.com/visitor-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $exhibits = [
            new Painting('Banana Sunrise', 1000),
            new ShipModel('Island Runner', 500, 80),
        ];

        foreach ([new LabelVisitor(), new InsuranceVisitor()] as $visitor) {
            foreach ($exhibits as $exhibit) {
                echo $exhibit->accept($visitor) . PHP_EOL;
            }
        }
    }
}
