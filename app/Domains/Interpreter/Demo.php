<?php

declare(strict_types=1);

namespace App\Domains\Interpreter;

/**
 * Runs the example from https://dulitharajapaksha.com/interpreter-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $bananaRule = new AllOf(new CropIs('banana'), new AreaAtLeast(10));
        $coconutRule = new AllOf(new CropIs('coconut'), new AreaAtLeast(20));
        $grant = new EitherOf($bananaRule, $coconutRule);

        foreach ([new Farm('banana', 12), new Farm('banana', 5), new Farm('coconut', 25)] as $farm) {
            echo "{$farm->crop}/{$farm->hectares}: "
                . ($grant->matches($farm) ? 'eligible' : 'not eligible') . PHP_EOL;
        }
    }
}
