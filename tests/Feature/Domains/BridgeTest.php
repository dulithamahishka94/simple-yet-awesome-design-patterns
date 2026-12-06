<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Bridge\Demo;
use Tests\TestCase;

/**
 * Bridge pattern: https://dulitharajapaksha.com/bridge-design-pattern
 */
final class BridgeTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            RADIO: NOTICE | Ferry delayed
            RADIO: URGENT | Harbour closed
            SMS: NOTICE | Ferry delayed
            SMS: URGENT | Harbour closed
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
