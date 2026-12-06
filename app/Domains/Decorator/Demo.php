<?php

declare(strict_types=1);

namespace App\Domains\Decorator;

/**
 * Runs the example from https://dulitharajapaksha.com/decorator-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        // Make Basic Bubble Tea.
        $basicBubbleTea = new BasicBubbleTea();

        // Add 1 x Milk.
        $basicBubbleTea = new Milk($basicBubbleTea);

        // Add 2 x Sugar.
        $basicBubbleTea = new Sugar($basicBubbleTea);
        $basicBubbleTea = new Sugar($basicBubbleTea);

        // Add healthy Jell-O Bubbles.
        $basicBubbleTea = new JelloBubbles($basicBubbleTea);

        // Addons details.
        echo 'Order Details : ' . $basicBubbleTea->description() . PHP_EOL;

        // Total amount.
        echo 'Total Amount : BR ' . number_format($basicBubbleTea->cost(), 2);
    }
}
