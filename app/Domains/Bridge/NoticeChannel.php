<?php

declare(strict_types=1);

namespace App\Domains\Bridge;

interface NoticeChannel
{
    public function send(string $message): string;
}
