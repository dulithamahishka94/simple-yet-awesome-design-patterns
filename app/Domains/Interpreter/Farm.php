<?php

declare(strict_types=1);

namespace App\Domains\Interpreter;

final readonly class Farm
{
    public string $crop;
    public int $hectares;

    public function __construct(string $crop, int $hectares)
    {
        $this->crop = $crop;
        $this->hectares = $hectares;
    }
}
