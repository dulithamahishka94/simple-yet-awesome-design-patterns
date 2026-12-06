<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\State\Demo;
use Tests\TestCase;

/**
 * State pattern: https://dulitharajapaksha.com/state-design-pattern
 */
final class StateTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Banana Man blends with normal people.
            Banana Man does hero stuff.
            Banana Man does villain stuff.
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
