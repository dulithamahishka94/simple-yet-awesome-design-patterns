<?php

declare(strict_types=1);

namespace App\Domains\TemplateMethod;

abstract class Inspection
{
    final public function inspect(string $caseId): void
    {
        echo 'Case opened: ' . $caseId . PHP_EOL;
        $passed = $this->passesChecks();
        echo 'Result recorded: ' . ($passed ? 'pass' : 'fail') . PHP_EOL;
        $this->afterRecording($caseId, $passed);
    }

    abstract protected function passesChecks(): bool;

    protected function afterRecording(string $caseId, bool $passed): void
    {
    }
}
