<?php

declare(strict_types=1);

namespace App\Domains\Singleton;

use PDO;

class DatabaseConnection {
    // Hold the class instance.
    private static $instance = null;
    private $connection;

    // The db connection is established in the private constructor.
    private function __construct() {
        $this->connection = new PDO('sqlite::memory:'); // An in-memory SQLite database stands in for the real one.
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new DatabaseConnection(); // Think of this PDO as the database connection.
        }

        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }
}
