<?php

declare(strict_types=1);

namespace App\Domains\Iterator;

final readonly class Book
{
    public string $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }
}
