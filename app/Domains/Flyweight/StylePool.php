<?php

declare(strict_types=1);

namespace App\Domains\Flyweight;

final class StylePool
{
    // Each saved lookup label points to one shared style.
    private array $styles = [];

    public function get(string $artwork, string $colour): BadgeStyle
    {
        $key = json_encode([$artwork, $colour], JSON_THROW_ON_ERROR);
        if (!isset($this->styles[$key])) {
            $this->styles[$key] = new BadgeStyle($artwork, $colour);
        }
        return $this->styles[$key];
    }

    public function count(): int
    {
        return count($this->styles);
    }
}
