<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\FactoryMethod\Demo;
use App\Domains\FactoryMethod\IslandOffice;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * FactoryMethod pattern: https://dulitharajapaksha.com/factory-method-design-pattern
 */
final class FactoryMethodTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Address checked. Bicycle delivery to Banana Market
            Address checked. Boat delivery to Coconut Island
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_an_empty_address_is_rejected_before_a_courier_is_made(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new IslandOffice)->dispatch('   ');
    }
}
