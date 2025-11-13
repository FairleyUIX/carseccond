<?php
require_once __DIR__ . '/../config/database.php';

try {
    $conn = getDB();

    $queries = [
        "CREATE TABLE IF NOT EXISTS news (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            image_path VARCHAR(255) NULL,
            author_id INT NOT NULL,
            is_published BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
        )"
    ];

    foreach ($queries as $sql) {
        try {
            $conn->exec($sql);
            echo "OK: " . $sql . "\n";
        } catch (Throwable $e) {
            if (strpos($e->getMessage(), 'already exists') !== false) {
                echo "SKIP (exists): " . $sql . "\n";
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

