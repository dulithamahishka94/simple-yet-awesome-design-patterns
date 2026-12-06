<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Iterator\Demo;
use Tests\TestCase;

/**
 * Iterator pattern: https://dulitharajapaksha.com/iterator-design-pattern
 */
final class IteratorTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            A Short History of Bananas
            The Harbour Years
            Coconut Soup
            First visitor: The Harbour Years
            Second visitor: A Short History of Bananas
            Fresh walk: 3 books
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
