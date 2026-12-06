<?php

declare(strict_types=1);

namespace App\Domains\Command;

final class StagePanel
{
    private array $queue = [];
    private array $history = [];

    public function queue(StageCommand $command): void
    {
        $this->queue[] = $command;
    }

    public function run(): void
    {
        while ($this->queue !== []) {
            $command = array_shift($this->queue);
            echo $command->execute() . PHP_EOL;
            $this->history[] = $command;
        }
    }

    public function undoLast(): string
    {
        $command = array_pop($this->history);
        if ($command === null) {
            return 'Nothing to undo';
        }
        return $command->undo();
    }
}
