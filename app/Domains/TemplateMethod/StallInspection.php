<?php

declare(strict_types=1);

namespace App\Domains\TemplateMethod;

final class StallInspection extends Inspection
{
    private bool $foodStoredSafely;

    public function __construct(bool $foodStoredSafely)
    {
        $this->foodStoredSafely = $foodStoredSafely;
    }

    protected function passesChecks(): bool
    {
        echo 'Checking food storage' . PHP_EOL;
        return $this->foodStoredSafely;
    }
}
