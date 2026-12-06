<?php

declare(strict_types=1);

namespace App\Domains\Visitor;

interface Exhibit
{
    public function accept(ExhibitVisitor $visitor): string;
}
