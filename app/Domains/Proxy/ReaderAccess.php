<?php

declare(strict_types=1);

namespace App\Domains\Proxy;

final readonly class ReaderAccess
{
    private array $permissions;

    public function __construct(array $permissions)
    {
        $this->permissions = $permissions;
    }

    public function mayReadTreaty(): bool
    {
        return in_array('treaty.read', $this->permissions, true);
    }
}
