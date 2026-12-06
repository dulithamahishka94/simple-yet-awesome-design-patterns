<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\AbstractFactory\Demo;
use Tests\TestCase;

/**
 * AbstractFactory pattern: https://dulitharajapaksha.com/abstract-factory-design-pattern
 */
final class AbstractFactoryTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Beach pass | Use the seaside gate
            Hill pass | Use the hill gate
            TXT.PHP_EOL);

        (new Demo)->run();
    }
}
