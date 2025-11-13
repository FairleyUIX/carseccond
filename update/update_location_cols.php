<?php
require_once __DIR__ . '/../config/database.php';

try {
	$conn = getDB();

	$queries = [
		"ALTER TABLE cars ADD COLUMN latitude DECIMAL(10,7) NULL AFTER price",
		"ALTER TABLE cars ADD COLUMN longitude DECIMAL(10,7) NULL AFTER latitude",
		"ALTER TABLE cars ADD COLUMN location_text VARCHAR(255) NULL AFTER longitude",
		"ALTER TABLE cars ADD COLUMN fuel_type VARCHAR(30) NULL AFTER price",
		"ALTER TABLE cars ADD COLUMN mileage INT NULL AFTER fuel_type",
		"ALTER TABLE cars ADD COLUMN car_type VARCHAR(30) NULL AFTER mileage"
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



