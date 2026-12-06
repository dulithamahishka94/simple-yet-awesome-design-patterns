<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Visitor\Demo;
use Tests\TestCase;

/**
 * Visitor pattern: https://dulitharajapaksha.com/visitor-design-pattern
 */
final class VisitorTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Painting: Banana Sunrise
            Ship model: Island Runner, 80 cm
            Painting coverage: BR 1000
            Ship coverage: BR 700
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
