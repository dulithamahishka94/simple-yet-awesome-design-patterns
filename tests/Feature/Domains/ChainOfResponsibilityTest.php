<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\ChainOfResponsibility\Demo;
use App\Domains\ChainOfResponsibility\PurchaseRequest;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * ChainOfResponsibility pattern: https://dulitharajapaksha.com/chain-of-responsibility-design-pattern
 */
final class ChainOfResponsibilityTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Clerk approved BR 200
            Manager approved BR 1200
            Treasury approved BR 10000
            Rejected: BR 40000 exceeds this chain
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_a_request_must_be_positive(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PurchaseRequest(0);
    }
}
