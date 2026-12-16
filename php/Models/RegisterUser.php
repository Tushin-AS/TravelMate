<?php

function registerUser($first_name, $last_name, $email, $password, $role) {
	$conn = getConnection();
	$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

	$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
	$stmt->bind_param("sssss", $first_name, $last_name, $email, $hashedPassword, $role);
	$result = $stmt->execute();

	$stmt->close();
	$conn->close();

	return $result;
}

function emailExists($email) {
	$conn = getConnection();

	$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
	$stmt->bind_param("s", $email);
	$stmt->execute();
	$stmt->store_result();

	$exists = $stmt->num_rows > 0;

	$stmt->close();
	$conn->close();

	return $exists;
}
?>