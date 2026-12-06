<?php

declare(strict_types=1);

namespace App\Domains\Visitor;

final class InsuranceVisitor implements ExhibitVisitor
{
    public function visitPainting(Painting $painting): string
    {
        return 'Painting coverage: BR ' . $painting->declaredValue;
    }

    public function visitShip(ShipModel $ship): string
    {
        return 'Ship coverage: BR ' . ($ship->declaredValue + 200);
    }
}
