<?php

declare(strict_types=1);

namespace App\Domains\Flyweight;

final readonly class BadgeStyle
{
    public string $artwork;
    public string $colour;

    public function __construct(string $artwork, string $colour)
    {
        $this->artwork = $artwork;
        $this->colour = $colour;
    }

    public function render(string $name, int $position): string
    {
        return "{$this->artwork}/{$this->colour}: {$name} at {$position}";
    }
}
