<?php

declare(strict_types=1);

namespace App\Domains\Command;

final class Curtain
{
    private bool $open = false;
    public function isOpen(): bool
    {
        return $this->open;
    }

    public function moveTo(bool $open): string
    {
        $this->open = $open;
        return $open ? 'Curtain open' : 'Curtain closed';
    }
}
