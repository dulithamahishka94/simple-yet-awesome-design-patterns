<?php

declare(strict_types=1);

namespace App\Domains\Mediator;

final class PortControl implements PortMediator
{
    private Dock $dock;
    private Tugboat $tug;
    private array $waiting = [];

    public function connect(Dock $dock, Tugboat $tug): void
    {
        $this->dock = $dock;
        $this->tug = $tug;
    }

    public function requestBerth(Vessel $vessel): void
    {
        echo 'Arrival requested: ' . $vessel->name . PHP_EOL;
        $this->waiting[] = $vessel;
        $this->dispatchNext();
    }

    public function berthFreed(): void
    {
        $this->dispatchNext();
    }

    private function dispatchNext(): void
    {
        if (!$this->dock->isFree() || $this->waiting === []) {
            return;
        }
        $vessel = array_shift($this->waiting);
        $this->tug->assist($vessel);
        $this->dock->assign($vessel);
    }
}
