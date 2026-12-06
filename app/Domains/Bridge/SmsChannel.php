<?php

declare(strict_types=1);

namespace App\Domains\Bridge;

final class SmsChannel implements NoticeChannel
{
    public function send(string $message): string
    {
        return 'SMS: ' . $message;
    }
}
