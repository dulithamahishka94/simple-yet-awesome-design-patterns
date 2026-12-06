<?php

declare(strict_types=1);

namespace App\Domains\Bridge;

abstract class Notice
{
    protected NoticeChannel $channel;

    public function __construct(NoticeChannel $channel)
    {
        $this->channel = $channel;
    }
    abstract public function announce(string $message): string;
}
