<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\TemplateMethod\Demo;
use Tests\TestCase;

/**
 * TemplateMethod pattern: https://dulitharajapaksha.com/template-method-design-pattern
 */
final class TemplateMethodTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Case opened: STALL-7
            Checking food storage
            Result recorded: pass
            Case opened: FERRY-2
            Checking life jackets
            Result recorded: fail
            Port notified: FERRY-2
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
