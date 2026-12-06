<?php

declare(strict_types=1);

namespace App\Domains\Visitor;

final class LabelVisitor implements ExhibitVisitor
{
    public function visitPainting(Painting $painting): string
    {
        return 'Painting: ' . $painting->title;
    }

    public function visitShip(ShipModel $ship): string
    {
        return "Ship model: {$ship->title}, {$ship->lengthCm} cm";
    }
}
