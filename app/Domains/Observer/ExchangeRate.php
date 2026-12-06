<?php

declare(strict_types=1);

namespace App\Domains\Observer;

interface ExchangeRate {
    function notifyBanks();
    function registerBank($bank);
    function removeBank($bank);
}
