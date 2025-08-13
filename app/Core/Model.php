<?php
namespace App\Core;

use PDO;

abstract class Model {
    protected PDO $db;

    public function __construct() {
        $this->db = static::connect();
    }

    private static function connect(): PDO {
        $host = getenv('DB_HOST');
        $dbname = getenv('DB_NAME');
        $username = getenv('DB_USER');
        $password = getenv('DB_PASS');

        $config = 'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8';

        return new PDO($config, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }
}
