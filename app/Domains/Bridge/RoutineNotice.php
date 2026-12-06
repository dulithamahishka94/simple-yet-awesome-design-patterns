<?php

declare(strict_types=1);

namespace App\Domains\Bridge;

final class RoutineNotice extends Notice
{
    public function announce(string $message): string
    {
        return $this->channel->send('NOTICE | ' . $message);
    }
}
