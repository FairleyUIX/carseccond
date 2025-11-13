<?php
require_once __DIR__ . '/../config/database.php';

try {
	$conn = getDB();

	$email = 'email@gmail.com';
	$username = 'admin';
	$fullName = 'Administrator';
	$phone = '081234567890';
	$passwordPlain = 'admin123';
	$role = 'admin';

	// Check if user already exists by email
	$check = $conn->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
	$check->bindValue(':email', $email);
	$check->execute();
	$exists = $check->fetch();

	if ($exists) {
		echo "SKIP: Admin with email $email already exists (id=" . $exists['id'] . ")\n";
		exit(0);
	}

	// Ensure username unique; if 'admin' taken, append numeric suffix
	$baseUsername = $username;
	$suffix = 1;
	while (true) {
		$uStmt = $conn->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
		$uStmt->bindValue(':u', $username);
		$uStmt->execute();
		if (!$uStmt->fetch()) break;
		$username = $baseUsername . $suffix;
		$suffix++;
	}

	$hashed = password_hash($passwordPlain, PASSWORD_DEFAULT);

	$insert = $conn->prepare('INSERT INTO users (username, email, password, full_name, phone, role, is_active) VALUES (:username, :email, :password, :full_name, :phone, :role, 1)');
	$insert->bindValue(':username', $username);
	$insert->bindValue(':email', $email);
	$insert->bindValue(':password', $hashed);
	$insert->bindValue(':full_name', $fullName);
	$insert->bindValue(':phone', $phone);
	$insert->bindValue(':role', $role);
	$insert->execute();

	echo "OK: Admin user created.\n";
	echo "Email: $email\n";
	echo "Password: $passwordPlain\n";
	echo "Username: $username\n";
} catch (Throwable $e) {
	echo 'ERR: ' . $e->getMessage() . "\n";
	exit(1);
}

