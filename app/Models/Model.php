<?php
namespace App\Models;

require_once __DIR__ . '/../../config/database.php';

abstract class Model {
    protected static function getDb() {
        static $pdo;
        if (!$pdo) {
            $pdo = getDatabaseConnection();
        }
        return $pdo;
    }
}