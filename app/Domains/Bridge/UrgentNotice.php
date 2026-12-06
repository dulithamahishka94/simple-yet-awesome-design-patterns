<?php

declare(strict_types=1);

namespace App\Domains\Bridge;

final class UrgentNotice extends Notice
{
    public function announce(string $message): string
    {
        return $this->channel->send('URGENT | ' . $message);
    }
}
