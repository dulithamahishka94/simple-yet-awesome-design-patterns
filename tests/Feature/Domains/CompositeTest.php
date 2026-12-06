<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Composite\Demo;
use App\Domains\Composite\Project;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * Composite pattern: https://dulitharajapaksha.com/composite-design-pattern
 */
final class CompositeTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Road: BR 1000
            Harbour: BR 500
            Transport: BR 1500
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_a_negative_budget_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Project(-1);
    }
}
