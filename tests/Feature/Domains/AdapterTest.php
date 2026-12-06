<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Adapter\Demo;
use Tests\TestCase;

/**
 * Adapter pattern: https://dulitharajapaksha.com/adapter-design-pattern
 */
final class AdapterTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Round Pin Connected
            TXT);

        (new Demo)->run();
    }
}
