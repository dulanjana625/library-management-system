<?php
include __DIR__ . '/../config/connection.php';
include __DIR__ . '/../admin_navbar.php';

$users = [];
$sql = "SELECT id, username, email, role, created_at FROM users ORDER BY username";
$result = $conn->query($sql);

if ($result) {
	$users = $result->fetch_all(MYSQLI_ASSOC);
}
$conn->close();
?>