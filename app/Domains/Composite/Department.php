<?php

declare(strict_types=1);

namespace App\Domains\Composite;

final class Department implements BudgetItem
{
    // A department can hold projects, other departments, or both.
    private array $children = [];

    public function add(BudgetItem $child): void
    {
        $this->children[] = $child;
    }

    public function total(): int
    {
        $sum = 0;
        foreach ($this->children as $child) {
            $sum += $child->total();
        }
        return $sum;
    }
}
