<?php

declare(strict_types=1);

namespace App\Domains\Proxy;

use RuntimeException;

final class ArchiveProxy implements Document
{
    private ?TreatyDocument $document = null;

    private ReaderAccess $access;

    public function __construct(ReaderAccess $access)
    {
        $this->access = $access;
    }

    public function read(): string
    {
        if (!$this->access->mayReadTreaty()) {
            throw new RuntimeException('Treaty access denied');
        }

        if ($this->document === null) {
            $this->document = new TreatyDocument();
        }
        return $this->document->read();
    }
}
