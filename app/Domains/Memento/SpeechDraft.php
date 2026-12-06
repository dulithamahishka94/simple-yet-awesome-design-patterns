<?php

declare(strict_types=1);

namespace App\Domains\Memento;

final class SpeechDraft
{
    private string $text;

    public function __construct(string $text)
    {
        $this->text = $text;
    }

    public function replace(string $text): void
    {
        $this->text = $text;
    }

    public function read(): string
    {
        return $this->text;
    }

    public function save(): DraftSnapshot
    {
        return new DraftSnapshot($this, $this->text);
    }

    public function restore(DraftSnapshot $snapshot): void
    {
        $snapshot->restoreFor($this);
    }
}
