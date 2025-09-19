<?php
namespace App\Core;

use PDO;
use PDOException;

class Model
{
    protected static $db;

    public function __construct()
    {
        if (!self::$db) {
            $config = require __DIR__ . '/../../config/database.php';
            try {
                self::$db = new PDO($config['dsn'], $config['user'], $config['pass'], $config['options']);
            } catch (PDOException $e) {
                die('Database connection failed: ' . $e->getMessage());
            }
        }
    }

    protected function db()
    {
        return self::$db;
    }
}
