<?php

declare(strict_types=1);

$databasePath = $argv[1] ?? null;
if ($databasePath === null || $databasePath === '') {
    fwrite(STDERR, "Usage: php tests/prepare_sqlite.php <database-path>\n");
    exit(1);
}

$pdo = new PDO('sqlite:' . $databasePath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$pdo->exec('DROP TABLE IF EXISTS users');
$pdo->exec(
    'CREATE TABLE users ('
    . 'id INTEGER PRIMARY KEY AUTOINCREMENT,'
    . 'name TEXT NOT NULL,'
    . 'age INTEGER NOT NULL,'
    . 'email TEXT NOT NULL UNIQUE'
    . ')'
);
$stmt = $pdo->prepare('INSERT INTO users (name, age, email) VALUES (?, ?, ?)');
$stmt->execute(['野比のび太', 10, 'nobita@example.com']);
$stmt->execute(['源静香', 10, 'shizuka@example.com']);

echo "SQLite fixture prepared.\n";
