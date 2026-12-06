<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Proxy\ArchiveProxy;
use App\Domains\Proxy\Demo;
use App\Domains\Proxy\ReaderAccess;
use Tests\TestCase;

/**
 * Proxy pattern: https://dulitharajapaksha.com/proxy-design-pattern
 */
final class ProxyTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Treaty access denied
            Loading treaty
            Treaty text
            Treaty text
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_the_treaty_is_not_loaded_until_it_is_read(): void
    {
        $proxy = new ArchiveProxy(new ReaderAccess(['treaty.read']));

        $this->expectOutputString('Loading treaty'.PHP_EOL);
        $this->assertSame('Treaty text', $proxy->read());
        $this->assertSame('Treaty text', $proxy->read());
    }
}
