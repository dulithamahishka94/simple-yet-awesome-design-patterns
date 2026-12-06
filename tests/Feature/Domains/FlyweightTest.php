<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Flyweight\Demo;
use Tests\TestCase;

/**
 * Flyweight pattern: https://dulitharajapaksha.com/flyweight-design-pattern
 */
final class FlyweightTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            banana/gold: Nila at 1
            banana/gold: Kamal at 2
            banana/green: Mala at 3
            Same gold style: yes
            Styles stored: 2
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
