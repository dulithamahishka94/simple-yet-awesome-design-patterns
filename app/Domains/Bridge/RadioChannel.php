<?php

declare(strict_types=1);

namespace App\Domains\Bridge;

final class RadioChannel implements NoticeChannel
{
    public function send(string $message): string
    {
        return 'RADIO: ' . $message;
    }
}
