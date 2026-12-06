<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Mediator\Demo;
use App\Domains\Mediator\Dock;
use App\Domains\Mediator\PortControl;
use App\Domains\Mediator\Tugboat;
use LogicException;
use Tests\TestCase;

/**
 * Mediator pattern: https://dulitharajapaksha.com/mediator-design-pattern
 */
final class MediatorTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Arrival requested: Banana One
            Tug assists: Banana One
            Berth assigned: Banana One
            Arrival requested: Coconut Two
            Berth released
            Tug assists: Coconut Two
            Berth assigned: Coconut Two
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_a_free_berth_cannot_be_released_again(): void
    {
        $control = new PortControl;
        $dock = new Dock($control);
        $control->connect($dock, new Tugboat);

        $this->expectException(LogicException::class);
        $dock->release();
    }
}
