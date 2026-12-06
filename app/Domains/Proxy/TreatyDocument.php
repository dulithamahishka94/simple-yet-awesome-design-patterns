<?php

declare(strict_types=1);

namespace App\Domains\Proxy;

final class TreatyDocument implements Document
{
    public function __construct()
    {
        echo 'Loading treaty' . PHP_EOL;
    }

    public function read(): string
    {
        return 'Treaty text';
    }
}
