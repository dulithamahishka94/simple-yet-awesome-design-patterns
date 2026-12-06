<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Decorator\BasicBubbleTea;
use App\Domains\Decorator\ColaBubbles;
use App\Domains\Decorator\Demo;
use App\Domains\Decorator\Milk;
use Tests\TestCase;

/**
 * Decorator pattern: https://dulitharajapaksha.com/decorator-design-pattern
 */
final class DecoratorTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Order Details : Basic Bubble Tea With 1 x Milk. With 1 x Sugar. With 1 x Sugar. With 1 x Jell-O Bubbles.
            Total Amount : BR 3.8
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_each_decorator_adds_its_cost_and_description(): void
    {
        $tea = new ColaBubbles(new Milk(new BasicBubbleTea));

        $this->assertEqualsWithDelta(3.55, $tea->cost(), 0.0001);
        $this->assertSame('Basic Bubble Tea With 1 x Milk. With 1 x Cola Bubbles.', $tea->description());
    }
}
