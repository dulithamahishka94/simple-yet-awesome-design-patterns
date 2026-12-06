<?php

declare(strict_types=1);

namespace App\Domains\Visitor;

interface ExhibitVisitor
{
    public function visitPainting(Painting $painting): string;
    public function visitShip(ShipModel $ship): string;
}
