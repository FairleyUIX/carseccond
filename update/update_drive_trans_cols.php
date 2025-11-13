<?php
require_once __DIR__ . '/../config/database.php';

try {
	$conn = getDB();

	$queries = [
		"ALTER TABLE cars ADD COLUMN drive_type VARCHAR(20) NULL AFTER car_type",
		"ALTER TABLE cars ADD COLUMN transmission VARCHAR(20) NULL AFTER drive_type"
	];

	foreach ($queries as $sql) {
		try {
			$conn->exec($sql);
			echo "OK: " . $sql . "\n";
		} catch (Throwable $e) {
			if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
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



