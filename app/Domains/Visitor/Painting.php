<?php

declare(strict_types=1);

namespace App\Domains\Visitor;

final readonly class Painting implements Exhibit
{
    public string $title;
    public int $declaredValue;

    public function __construct(string $title, int $declaredValue)
    {
        $this->title = $title;
        $this->declaredValue = $declaredValue;
    }

    public function accept(ExhibitVisitor $visitor): string
    {
        return $visitor->visitPainting($this);
    }
}
