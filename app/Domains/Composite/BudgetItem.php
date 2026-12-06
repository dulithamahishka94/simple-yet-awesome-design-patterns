<?php

declare(strict_types=1);

namespace App\Domains\Composite;

interface BudgetItem
{
    public function total(): int;
}
