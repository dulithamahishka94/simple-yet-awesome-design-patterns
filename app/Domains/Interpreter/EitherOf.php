<?php

declare(strict_types=1);

namespace App\Domains\Interpreter;

final readonly class EitherOf implements GrantRule
{
    private GrantRule $left;
    private GrantRule $right;

    public function __construct(GrantRule $left, GrantRule $right)
    {
        $this->left = $left;
        $this->right = $right;
    }

    public function matches(Farm $farm): bool
    {
        return $this->left->matches($farm) || $this->right->matches($farm);
    }
}
