<?php

declare(strict_types=1);

namespace App\Domains\Singleton;

/**
 * Runs the example from https://dulitharajapaksha.com/singleton-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $connection1 = DatabaseConnection::getInstance();
        $connection2 = DatabaseConnection::getInstance();
        $connection3 = DatabaseConnection::getInstance();

        if (($connection1 === $connection2) && ($connection2 === $connection3)) {
            echo "Connections are same";
        } else {
            echo "Connections are different";
        }
    }
}
