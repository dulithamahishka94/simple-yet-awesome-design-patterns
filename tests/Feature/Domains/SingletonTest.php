<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Singleton\DatabaseConnection;
use App\Domains\Singleton\Demo;
use PDO;
use Tests\TestCase;

/**
 * Singleton pattern: https://dulitharajapaksha.com/singleton-design-pattern
 */
final class SingletonTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Connections are same
            TXT);

        (new Demo)->run();
    }

    public function test_the_single_instance_holds_one_pdo_connection(): void
    {
        $connection = DatabaseConnection::getInstance()->getConnection();

        $this->assertInstanceOf(PDO::class, $connection);
        $this->assertSame($connection, DatabaseConnection::getInstance()->getConnection());
    }

    public function test_the_instance_cannot_be_cloned(): void
    {
        $this->expectException(\Error::class);

        clone DatabaseConnection::getInstance();
    }

    public function test_the_constructor_cannot_be_called_from_outside(): void
    {
        $this->assertTrue((new \ReflectionMethod(DatabaseConnection::class, '__construct'))->isPrivate());
    }
}
