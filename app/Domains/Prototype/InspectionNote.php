<?php

declare(strict_types=1);

namespace App\Domains\Prototype;

final class InspectionNote
{
    public string $text;

    public function __construct(string $text)
    {
        $this->text = $text;
    }
}
