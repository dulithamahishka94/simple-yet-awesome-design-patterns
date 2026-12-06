<?php

declare(strict_types=1);

namespace App\Domains\ChainOfResponsibility;

/**
 * Runs the example from https://dulitharajapaksha.com/chain-of-responsibility-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $treasury = new BudgetOfficer('Treasury', 30000);
        $manager = new BudgetOfficer('Manager', 3000, $treasury);
        $clerk = new BudgetOfficer('Clerk', 300, $manager);

        foreach ([200, 1200, 10000, 40000] as $amount) {
            echo $clerk->approve(new PurchaseRequest($amount)) . PHP_EOL;
        }
    }
}
