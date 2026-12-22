<?php

session_start();
if (!isset($_SESSION['username'])) {
	header('Location: ../login.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: ../profile.php');
	exit;
}

$user_id = intval($_POST['user_id']);
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$mysqli = new mysqli('localhost', 'root', '', 'library_manager');
if ($mysqli->connect_error)
	die('DB error');

if ($password !== '') {
	$hash = password_hash($password, PASSWORD_DEFAULT);
	$stmt = $mysqli->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
	$stmt->bind_param('sssi', $username, $email, $hash, $user_id);
} else {
	$stmt = $mysqli->prepare("UPDATE users SET username=?, email=? WHERE id=?");
	$stmt->bind_param('ssi', $username, $email, $user_id);
}
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
	$_SESSION['username'] = $username;
	$msg = 'Profile updated.';
} else {
	$msg = 'Update failed.';
}
$mysqli->close();

header('Location: ../profile.php?msg=' . urlencode($msg));
exit;