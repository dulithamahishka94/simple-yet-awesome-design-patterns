<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Builder\Demo;
use App\Domains\Builder\KitBuilder;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * Builder pattern: https://dulitharajapaksha.com/builder-design-pattern
 */
final class BuilderTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            River: 6 water, 4 meals, 2 blankets
            Hill: 3 water, 2 meals, 5 blankets
            A kit needs water and meals.
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_a_kit_without_water_and_meals_cannot_be_built(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('A kit needs water and meals.');

        (new KitBuilder)->blankets(2)->build();
    }
}
