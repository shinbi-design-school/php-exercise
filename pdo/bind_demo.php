<?php

declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');

$pdo = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec('CREATE TABLE samples (id INTEGER PRIMARY KEY AUTOINCREMENT, method TEXT, value TEXT)');

$value = 'bindValue を呼んだ時点';
$stmt = $pdo->prepare('INSERT INTO samples (method, value) VALUES (:method, :value)');
$stmt->bindValue(':method', 'bindValue', PDO::PARAM_STR);
$stmt->bindValue(':value', $value, PDO::PARAM_STR);
$value = 'execute の直前に変更';
$stmt->execute();

$value = 'bindParam を呼んだ時点';
$stmt = $pdo->prepare('INSERT INTO samples (method, value) VALUES (:method, :value)');
$stmt->bindValue(':method', 'bindParam', PDO::PARAM_STR);
$stmt->bindParam(':value', $value, PDO::PARAM_STR);
$value = 'execute の直前に変更';
$stmt->execute();

$rows = $pdo->query('SELECT method, value FROM samples ORDER BY id')->fetchAll();

foreach ($rows as $row) {
    echo $row['method'] . ': ' . $row['value'] . PHP_EOL;
}

