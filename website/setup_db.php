<?php
$c = require __DIR__ . '/config.php';
try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $c['db_host'], $c['db_name']),
        $c['db_user'],
        $c['db_pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "DB_OK\n";
    $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
    $pdo->exec($sql);
    echo "SCHEMA_OK\n";
    $lot = file_get_contents(__DIR__ . '/sql/lottery.sql');
    if ($lot) {
        $pdo->exec($lot);
        echo "LOTTERY_OK\n";
    }
} catch (Throwable $e) {
    fwrite(STDERR, "DB_FAIL: " . $e->getMessage() . "\n");
    exit(1);
}
