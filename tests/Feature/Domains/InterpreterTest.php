<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Interpreter\Demo;
use Tests\TestCase;

/**
 * Interpreter pattern: https://dulitharajapaksha.com/interpreter-design-pattern
 */
final class InterpreterTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            banana/12: eligible
            banana/5: not eligible
            coconut/25: eligible
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
