<?php

declare(strict_types=1);

namespace App\Domains\ChainOfResponsibility;

interface Approver
{
    public function approve(PurchaseRequest $request): string;
}
