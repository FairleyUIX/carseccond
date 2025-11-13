<?php
require_once __DIR__ . '/../config/database.php';

try {
	$conn = getDB();

	$queries = [
		"ALTER TABLE cars ADD COLUMN installment_available BOOLEAN DEFAULT FALSE AFTER is_approved",
		"ALTER TABLE cars ADD COLUMN installment_amount DECIMAL(15,2) DEFAULT NULL AFTER installment_available",
		"ALTER TABLE cars ADD COLUMN installment_tenor INT DEFAULT NULL AFTER installment_amount",
		"ALTER TABLE cars ADD COLUMN installment_monthly DECIMAL(15,2) DEFAULT NULL AFTER installment_tenor"
	];

	foreach ($queries as $sql) {
		try {
			$conn->exec($sql);
			echo "OK: " . $sql . "\n";
		} catch (Throwable $e) {
			// If column already exists, skip; otherwise report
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



