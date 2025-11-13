<?php
require_once __DIR__ . '/../config/database.php';

try {
    $conn = getDB();

    $queries = [
        "ALTER TABLE news DROP COLUMN image_path"
    ];

    foreach ($queries as $sql) {
        try {
            $conn->exec($sql);
            echo "OK: " . $sql . "\n";
        } catch (Throwable $e) {
            if (strpos($e->getMessage(), 'doesn\'t exist') !== false) {
                echo "SKIP (column doesn't exist): " . $sql . "\n";
            } else {
                echo "ERR: " . $e->getMessage() . "\n";
            }
        }
    }

    echo "Done.\n";
} catch (Throwable $e) {
    echo 'Fatal: ' . $e->getMessage() . "\n";
}
?>

