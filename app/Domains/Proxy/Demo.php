<?php

declare(strict_types=1);

namespace App\Domains\Proxy;

use RuntimeException;

/**
 * Runs the example from https://dulitharajapaksha.com/proxy-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $visitor = new ArchiveProxy(new ReaderAccess([]));
        try {
            $visitor->read();
        } catch (RuntimeException $error) {
            echo $error->getMessage() . PHP_EOL;
        }

        $researcher = new ArchiveProxy(new ReaderAccess(['treaty.read']));
        echo $researcher->read() . PHP_EOL;
        echo $researcher->read() . PHP_EOL;
    }
}
