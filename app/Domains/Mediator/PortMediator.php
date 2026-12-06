<?php

declare(strict_types=1);

namespace App\Domains\Mediator;

interface PortMediator
{
    public function requestBerth(Vessel $vessel): void;
    public function berthFreed(): void;
}
