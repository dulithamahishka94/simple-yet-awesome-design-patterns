<?php

declare(strict_types=1);

namespace App\Domains\Mediator;

use LogicException;

final class Dock
{
    private bool $free = true;
    private PortMediator $control;

    public function __construct(PortMediator $control)
    {
        $this->control = $control;
    }

    public function isFree(): bool
    {
        return $this->free;
    }

    public function assign(Vessel $vessel): void
    {
        if (!$this->free) {
            throw new LogicException('Berth occupied.');
        }
        $this->free = false;
        echo 'Berth assigned: ' . $vessel->name . PHP_EOL;
    }

    public function release(): void
    {
        if ($this->free) {
            throw new LogicException('Berth already free.');
        }
        $this->free = true;
        echo 'Berth released' . PHP_EOL;
        $this->control->berthFreed();
    }
}
