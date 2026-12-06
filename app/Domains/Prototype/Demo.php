<?php

declare(strict_types=1);

namespace App\Domains\Prototype;

/**
 * Runs the example from https://dulitharajapaksha.com/prototype-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $template = new MarketPermit(
            'Template',
            '18:00-22:00',
            new InspectionNote('Inspection pending'),
        );

        $books = clone $template;
        $books->stall = 'Banana Books';
        $books->inspection->text = 'Fire exit checked';

        $cakes = clone $template;
        $cakes->stall = 'Coconut Cakes';
        $cakes->inspection->text = 'Food storage checked';

        echo $template->stall . ': ' . $template->inspection->text . PHP_EOL;
        echo $books->stall . ': ' . $books->inspection->text . PHP_EOL;
        echo $cakes->stall . ': ' . $cakes->inspection->text . PHP_EOL;
        echo 'Notes are separate: '
            . ($books->inspection !== $cakes->inspection ? 'yes' : 'no') . PHP_EOL;
    }
}
