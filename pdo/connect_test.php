<?php

declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');

try {
    require __DIR__ . '/db.php';
    echo "接続成功!\n";
} catch (PDOException $e) {
    http_response_code(500);
    echo '接続失敗: ' . $e->getMessage() . "\n";
}

