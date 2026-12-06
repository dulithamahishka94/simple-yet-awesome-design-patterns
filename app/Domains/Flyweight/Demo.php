<?php

declare(strict_types=1);

namespace App\Domains\Flyweight;

/**
 * Runs the example from https://dulitharajapaksha.com/flyweight-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $pool = new StylePool();
        $first = new ParadeBadge($pool->get('banana', 'gold'), 'Nila', 1);
        $second = new ParadeBadge($pool->get('banana', 'gold'), 'Kamal', 2);
        $volunteer = new ParadeBadge($pool->get('banana', 'green'), 'Mala', 3);

        echo $first->render() . PHP_EOL;
        echo $second->render() . PHP_EOL;
        echo $volunteer->render() . PHP_EOL;
        echo 'Same gold style: ' . ($first->style === $second->style ? 'yes' : 'no') . PHP_EOL;
        echo 'Styles stored: ' . $pool->count() . PHP_EOL;
    }
}
