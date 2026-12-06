<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

final class BeachPass implements EntryPass
{
    public function label(): string
    {
        return 'Beach pass';
    }
}
