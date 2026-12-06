<?php

declare(strict_types=1);

namespace App\Domains\Memento;

use LogicException;

final class DraftHistory
{
    private array $snapshots = [];

    public function checkpoint(SpeechDraft $draft): void
    {
        $this->snapshots[] = $draft->save();
    }

    public function undo(SpeechDraft $draft): void
    {
        $snapshot = end($this->snapshots);
        if ($snapshot === false) {
            throw new LogicException('No saved draft.');
        }
        $draft->restore($snapshot);
        array_pop($this->snapshots);
    }
}
