<?php

declare(strict_types=1);

namespace App\Domains\Proxy;

interface Document
{
    public function read(): string;
}
