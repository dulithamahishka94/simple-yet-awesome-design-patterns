<?php

declare(strict_types=1);

namespace App\Domains\ChainOfResponsibility;

use InvalidArgumentException;

final readonly class PurchaseRequest
{
    public int $amount;

    public function __construct(int $amount)
    {
        $this->amount = $amount;
        if ($amount <= 0) {
            throw new InvalidArgumentException('Amount must be positive.');
        }
    }
}
