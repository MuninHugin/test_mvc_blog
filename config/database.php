<?php
function getDatabaseConnection() {
    $config = require __DIR__ . '/db.php';
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";
    return new PDO($dsn, $config['user'], $config['pass']);
}