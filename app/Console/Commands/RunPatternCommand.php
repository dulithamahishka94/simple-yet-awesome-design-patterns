<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

final class RunPatternCommand extends Command
{
    protected $signature = 'pattern:run
        {pattern? : The pattern to run, for example "factory-method". Leave it out to list every pattern.}
        {--all : Run every pattern, one after another.}';

    protected $description = 'Run the example code of a design pattern from the Design Patterns 101 series';

    public function handle(): int
    {
        $patterns = $this->patterns();

        if ($this->option('all')) {
            foreach ($patterns as $key => $domain) {
                $this->runPattern($key, $domain);
            }

            return self::SUCCESS;
        }

        $key = $this->argument('pattern');

        if ($key === null) {
            $this->table(['Pattern', 'Domain', 'Blog post'], $patterns->map(fn (string $domain, string $key) => [
                $key,
                "App\\Domains\\{$domain}",
                "https://dulitharajapaksha.com/{$key}-design-pattern",
            ])->values()->all());
            $this->line('Run one with: php artisan pattern:run <pattern>');

            return self::SUCCESS;
        }

        if (! $patterns->has($key)) {
            $this->error("Unknown pattern \"{$key}\". Run php artisan pattern:run to list them.");

            return self::FAILURE;
        }

        $this->runPattern($key, $patterns->get($key));

        return self::SUCCESS;
    }

    /**
     * @return Collection<string, string> pattern key => domain folder name
     */
    private function patterns(): Collection
    {
        return collect(File::directories(app_path('Domains')))
            ->map(fn (string $path) => basename($path))
            ->filter(fn (string $domain) => class_exists("App\\Domains\\{$domain}\\Demo"))
            ->mapWithKeys(fn (string $domain) => [Str::kebab($domain) => $domain])
            ->sortKeys();
    }

    private function runPattern(string $key, string $domain): void
    {
        $demo = "App\\Domains\\{$domain}\\Demo";

        $this->components->info(Str::headline($key).' pattern');

        ob_start();
        try {
            (new $demo)->run();
        } finally {
            $output = (string) ob_get_clean();
        }

        $this->line(rtrim($output));
        $this->newLine();
    }
}
