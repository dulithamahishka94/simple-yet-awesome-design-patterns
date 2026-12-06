<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class RunPatternCommandTest extends TestCase
{
    public function test_it_lists_all_23_patterns(): void
    {
        $this->artisan('pattern:run')
            ->expectsOutputToContain('factory-method')
            ->expectsOutputToContain('chain-of-responsibility')
            ->expectsOutputToContain('visitor')
            ->assertSuccessful();

        $this->assertCount(23, glob(app_path('Domains/*/Demo.php')));
    }

    public function test_it_runs_one_pattern(): void
    {
        $this->artisan('pattern:run', ['pattern' => 'factory-method'])
            ->expectsOutputToContain('Address checked. Boat delivery to Coconut Island')
            ->assertSuccessful();
    }

    public function test_it_runs_every_pattern(): void
    {
        $this->artisan('pattern:run', ['--all' => true])
            ->expectsOutputToContain('Round Pin Connected')
            ->expectsOutputToContain('Ship coverage: BR 700')
            ->assertSuccessful();
    }

    public function test_it_rejects_an_unknown_pattern(): void
    {
        $this->artisan('pattern:run', ['pattern' => 'banana'])
            ->expectsOutputToContain('Unknown pattern "banana"')
            ->assertFailed();
    }
}
