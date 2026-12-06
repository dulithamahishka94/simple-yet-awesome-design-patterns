<?php

declare(strict_types=1);

namespace App\Domains\Composite;

use InvalidArgumentException;

final class Project implements BudgetItem
{
    private int $amount;

    public function __construct(int $amount)
    {
        $this->amount = $amount;
        if ($amount < 0) {
            throw new InvalidArgumentException('Budget cannot be negative.');
        }
    }

    public function total(): int
    {
        return $this->amount;
    }
}
