<?php

declare(strict_types=1);

namespace App\Domains\Memento;

/**
 * Runs the example from https://dulitharajapaksha.com/memento-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $draft = new SpeechDraft('Welcome to the night market.');
        $history = new DraftHistory();
        $history->checkpoint($draft);
        $draft->replace('Let me begin with my many achievements.');
        echo 'Edited: ' . $draft->read() . PHP_EOL;
        $history->undo($draft);
        echo 'Restored: ' . $draft->read() . PHP_EOL;
    }
}
