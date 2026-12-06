<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Facade\Demo;
use Tests\TestCase;

/**
 * Facade pattern: https://dulitharajapaksha.com/facade-design-pattern
 */
final class FacadeTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Ferry seat for Nila
            Hotel room for Nila
            Direct service: Ferry seat for Kamal
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
