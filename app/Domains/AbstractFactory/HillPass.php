<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

final class HillPass implements EntryPass
{
    public function label(): string
    {
        return 'Hill pass';
    }
}
