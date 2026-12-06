<?php

declare(strict_types=1);

namespace App\Domains\Observer;

class CBBR implements ExchangeRate {
    private $dollarRate = 100;
    private $banksList = [];

    public function setDollarRate($rate) {
        $this->dollarRate = $rate;
        $this->notifyBanks();
    }

    public function registerBank($bank) {
        $this->banksList[] = $bank;
    }

    public function removeBank($bank) {
        $this->banksList = array_values(array_filter(
            $this->banksList,
            fn ($registeredBank) => $registeredBank !== $bank,
        ));
    }

    public function notifyBanks() {
        foreach ($this->banksList as $key => $bank) {
            $bank->updateRate($this->dollarRate);
        }
    }
}
