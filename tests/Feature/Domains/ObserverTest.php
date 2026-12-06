<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Observer\BananaBankOne;
use App\Domains\Observer\CBBR;
use App\Domains\Observer\Demo;
use Tests\TestCase;

/**
 * Observer pattern: https://dulitharajapaksha.com/observer-design-pattern
 */
final class ObserverTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            USD rate in Banana Bank One is 356
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_a_removed_bank_is_no_longer_notified(): void
    {
        $centralBank = new CBBR;
        $bank = new BananaBankOne($centralBank);
        $centralBank->removeBank($bank);

        $this->expectOutputString('');
        $centralBank->setDollarRate(500);
    }

    public function test_every_registered_bank_is_notified(): void
    {
        $centralBank = new CBBR;
        new BananaBankOne($centralBank);
        new BananaBankOne($centralBank);

        $this->expectOutputString(str_repeat('USD rate in Banana Bank One is 200'.PHP_EOL, 2));
        $centralBank->setDollarRate(200);
    }
}
