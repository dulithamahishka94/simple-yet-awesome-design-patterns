<?php

declare(strict_types=1);

namespace App\Domains\Mediator;

final class Vessel
{
    public readonly string $name;
    private PortMediator $control;

    public function __construct(string $name, PortMediator $control)
    {
        $this->name = $name;
        $this->control = $control;
    }

    public function arrive(): void
    {
        $this->control->requestBerth($this);
    }
}
