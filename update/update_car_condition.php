<?php
require_once __DIR__ . '/../config/database.php';

try {
    $conn = getDB();

    $queries = [
        "ALTER TABLE cars ADD COLUMN car_condition ENUM('new', 'second_hand') DEFAULT 'second_hand' AFTER car_type"
    ];

    foreach ($queries as $sql) {
        try {
            $conn->exec($sql);
            echo "OK: " . $sql . "\n";
        } catch (Throwable $e) {
            if (strpos($e->getMessage(), 'already exists') !== false) {
                echo "SKIP (column exists): " . $sql . "\n";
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

