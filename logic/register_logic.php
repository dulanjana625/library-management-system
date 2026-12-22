<?php
include __DIR__ . '/../config/connection.php';

$username = $email = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$username = trim($_POST['username']);
	$email = trim($_POST['email']);
	$password = $_POST['password'];

	if (empty($username) || empty($email) || empty($password)) {
		$error = "All fields are required!";
	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$error = "Invalid email format.";
	} else {

		$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
		$stmt->bind_param("ss", $username, $email);
		$stmt->execute();
		$stmt->store_result();

		if ($stmt->num_rows > 0) {
			$error = "Username or email already taken!";
		} else {
			$hashed_password = password_hash($password, PASSWORD_DEFAULT);

			$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
			$stmt->bind_param("sss", $username, $email, $hashed_password);

			if ($stmt->execute()) {
				header("Location: login.php?status=registered");
				exit();
			} else {
				$error = "Error: " . $stmt->error;
			}
		}
		$stmt->close();
	}
}

$conn->close();
?>