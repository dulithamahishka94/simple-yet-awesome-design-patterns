<?php

declare(strict_types=1);

namespace App\Domains\ChainOfResponsibility;

final class BudgetOfficer implements Approver
{
    private string $name;
    private int $limit;
    private ?Approver $next;

    public function __construct(
        string $name,
        int $limit,
        ?Approver $next = null,
    ) {
        $this->name = $name;
        $this->limit = $limit;
        $this->next = $next;
    }

    public function approve(PurchaseRequest $request): string
    {
        if ($request->amount <= $this->limit) {
            return "{$this->name} approved BR {$request->amount}";
        }

        if ($this->next !== null) {
            return $this->next->approve($request);
        }

        return "Rejected: BR {$request->amount} exceeds this chain";
    }
}
