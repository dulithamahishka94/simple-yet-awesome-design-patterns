<?php

declare(strict_types=1);

namespace App\Domains\Mediator;

final class Tugboat
{
    public function assist(Vessel $vessel): void
    {
        echo 'Tug assists: ' . $vessel->name . PHP_EOL;
    }
}
