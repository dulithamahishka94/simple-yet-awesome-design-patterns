<?php

declare(strict_types=1);

namespace App\Domains\Command;

interface StageCommand
{
    public function execute(): string;
    public function undo(): string;
}
