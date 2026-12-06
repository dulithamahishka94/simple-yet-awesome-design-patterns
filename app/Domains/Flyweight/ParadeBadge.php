<?php

declare(strict_types=1);

namespace App\Domains\Flyweight;

final readonly class ParadeBadge
{
    public BadgeStyle $style;
    private string $name;
    private int $position;

    public function __construct(
        BadgeStyle $style,
        string $name,
        int $position,
    ) {
        $this->style = $style;
        $this->name = $name;
        $this->position = $position;
    }

    public function render(): string
    {
        return $this->style->render($this->name, $this->position);
    }
}
