<?php

declare(strict_types=1);

function assertSameValue(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        fwrite(STDERR, "FAIL: {$message}\nexpected: " . var_export($expected, true)
            . "\nactual: " . var_export($actual, true) . "\n");
        exit(1);
    }

    echo "PASS: {$message}\n";
}

$pdo = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec('CREATE TABLE samples (id INTEGER PRIMARY KEY AUTOINCREMENT, value TEXT NOT NULL)');

$value = '最初の値';
$byValue = $pdo->prepare('INSERT INTO samples (value) VALUES (:value)');
$byValue->bindValue(':value', $value, PDO::PARAM_STR);
$value = '変更後の値';
$byValue->execute();

$value = '最初の値';
$byReference = $pdo->prepare('INSERT INTO samples (value) VALUES (:value)');
$byReference->bindParam(':value', $value, PDO::PARAM_STR);
$value = '変更後の値';
$byReference->execute();

$values = $pdo->query('SELECT value FROM samples ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);

assertSameValue('最初の値', $values[0], 'bindValue は呼び出し時点の値を固定する');
assertSameValue('変更後の値', $values[1], 'bindParam は execute 時点の変数の値を使う');
assertSameValue(2, count($values), '2 件とも正常に INSERT できる');

echo "All tests passed.\n";
