<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
header('Content-Type: text/plain; charset=utf-8');

try {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(', ', $tables) . "\n";
    foreach (['roles','users','tasks'] as $t) {
        try {
            $cnt = $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
            echo "$t: $cnt rows\n";
        } catch (Throwable $e) {
            echo "$t: error (" . $e->getMessage() . ")\n";
        }
    }
    echo "DB OK\n";
} catch (Throwable $e) {
    echo "DB error: " . $e->getMessage() . "\n";
}
