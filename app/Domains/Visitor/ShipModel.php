<?php

declare(strict_types=1);

namespace App\Domains\Visitor;

final readonly class ShipModel implements Exhibit
{
    public string $title;
    public int $declaredValue;
    public int $lengthCm;

    public function __construct(
        string $title,
        int $declaredValue,
        int $lengthCm,
    ) {
        $this->title = $title;
        $this->declaredValue = $declaredValue;
        $this->lengthCm = $lengthCm;
    }

    public function accept(ExhibitVisitor $visitor): string
    {
        return $visitor->visitShip($this);
    }
}
