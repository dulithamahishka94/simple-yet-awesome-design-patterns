<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Prototype\Demo;
use Tests\TestCase;

/**
 * Prototype pattern: https://dulitharajapaksha.com/prototype-design-pattern
 */
final class PrototypeTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Template: Inspection pending
            Banana Books: Fire exit checked
            Coconut Cakes: Food storage checked
            Notes are separate: yes
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
