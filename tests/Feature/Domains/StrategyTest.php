<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Strategy\CheeseSandwich;
use App\Domains\Strategy\Chef;
use App\Domains\Strategy\Demo;
use App\Domains\Strategy\VegeSandwich;
use Tests\TestCase;

/**
 * Strategy pattern: https://dulitharajapaksha.com/strategy-design-pattern
 */
final class StrategyTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Chicken filling has been added to the sandwich
            TXT);

        (new Demo)->run();
    }

    public function test_the_chef_uses_whichever_filling_it_is_given(): void
    {
        $this->expectOutputString(
            'Cheese filling has been added to the sandwich'
            .'Vegetable filling has been added to the sandwich'
        );

        (new Chef(new CheeseSandwich))->useFilling();
        (new Chef(new VegeSandwich))->useFilling();
    }
}
