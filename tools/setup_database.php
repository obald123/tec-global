<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$config = database_config();
if (!preg_match('/^[A-Za-z0-9_]+$/', $config['name'])) {
    fwrite(STDERR, "DB_NAME may contain only letters, numbers, and underscores.\n");
    exit(1);
}

$server = new PDO(
    sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $config['host'], $config['port']),
    $config['user'],
    $config['password'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$server->exec(
    'CREATE DATABASE IF NOT EXISTS `' . $config['name'] . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
);

$pdo = database_connection();
$schema = file_get_contents(__DIR__ . '/../database/schema.sql');
if ($schema === false) {
    throw new RuntimeException('Could not read the database schema.');
}

foreach (preg_split('/;\s*(?:\r?\n|$)/', $schema, -1, PREG_SPLIT_NO_EMPTY) as $statement) {
    $pdo->exec($statement);
}

require __DIR__ . '/../database/import_legacy.php';
