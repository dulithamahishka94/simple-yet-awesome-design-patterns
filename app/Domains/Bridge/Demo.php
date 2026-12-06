<?php

declare(strict_types=1);

namespace App\Domains\Bridge;

/**
 * Runs the example from https://dulitharajapaksha.com/bridge-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        foreach ([new RadioChannel(), new SmsChannel()] as $channel) {
            echo (new RoutineNotice($channel))->announce('Ferry delayed') . PHP_EOL;
            echo (new UrgentNotice($channel))->announce('Harbour closed') . PHP_EOL;
        }
    }
}
