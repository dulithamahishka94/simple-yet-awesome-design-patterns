<?php

declare(strict_types=1);

namespace App\Domains\Interpreter;

final readonly class CropIs implements GrantRule
{
    private string $crop;

    public function __construct(string $crop)
    {
        $this->crop = $crop;
    }

    public function matches(Farm $farm): bool
    {
        return $farm->crop === $this->crop;
    }
}
