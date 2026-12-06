<?php

declare(strict_types=1);

namespace App\Domains\Command;

/**
 * Runs the example from https://dulitharajapaksha.com/command-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $curtain = new Curtain();
        $panel = new StagePanel();
        $panel->queue(new SetCurtain($curtain, true));
        $panel->queue(new SetCurtain($curtain, false));
        echo 'Before show: ' . ($curtain->isOpen() ? 'open' : 'closed') . PHP_EOL;
        $panel->run();
        echo 'Undo: ' . $panel->undoLast() . PHP_EOL;
        echo 'Undo: ' . $panel->undoLast() . PHP_EOL;
    }
}
