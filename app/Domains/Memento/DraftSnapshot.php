<?php

declare(strict_types=1);

namespace App\Domains\Memento;

use LogicException;

final readonly class DraftSnapshot
{
    private SpeechDraft $owner;
    private string $text;

    public function __construct(SpeechDraft $owner, string $text)
    {
        $this->owner = $owner;
        $this->text = $text;
    }

    public function restoreFor(SpeechDraft $owner): void
    {
        if ($owner !== $this->owner) {
            throw new LogicException('Snapshot belongs to another draft.');
        }
        $owner->replace($this->text);
    }
}
