<?php

declare(strict_types=1);

namespace App\Domains\Interpreter;

interface GrantRule
{
    public function matches(Farm $farm): bool;
}
