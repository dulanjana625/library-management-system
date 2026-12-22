<?php
include __DIR__ . '/../config/connection.php';
$error = "";

if (isset($_SESSION['user_id'])) {
	header("Location: index.php");
	exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$username = trim($_POST['username']);
	$password = $_POST['password'];

	if (empty($username) || empty($password)) {
		$error = "Username and password are required!";
	} else {
		$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ?");
		$stmt->bind_param("ss", $username, $username);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($result->num_rows == 1) {
			$user = $result->fetch_assoc();
			if (password_verify($password, $user['password'])) {
				$_SESSION['user_id'] = $user['id'];
				$_SESSION['username'] = $user['username'];
				$_SESSION['role'] = $user['role'];


				if ($user['role'] === 'admin') {
					header("Location: admin_dashboard.php");
				} else {
					header("Location: index.php");
				}
				exit();


			} else {
				$error = "Invalid username or password.";
			}
		} else {
			$error = "Invalid username or password.";
		}
		$stmt->close();
	}
}

$conn->close();
?>