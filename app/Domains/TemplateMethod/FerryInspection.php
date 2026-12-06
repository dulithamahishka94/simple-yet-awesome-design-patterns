<?php

declare(strict_types=1);

namespace App\Domains\TemplateMethod;

final class FerryInspection extends Inspection
{
    private bool $lifeJacketsReady;

    public function __construct(bool $lifeJacketsReady)
    {
        $this->lifeJacketsReady = $lifeJacketsReady;
    }

    protected function passesChecks(): bool
    {
        echo 'Checking life jackets' . PHP_EOL;
        return $this->lifeJacketsReady;
    }

    protected function afterRecording(string $caseId, bool $passed): void
    {
        echo 'Port notified: ' . $caseId . PHP_EOL;
    }
}
