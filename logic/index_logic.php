<?php
include __DIR__ . '/../config/connection.php';
check_login();
$message = '';
$books = [];

$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM books WHERE is_deleted = 0";
if ($search) {
	$sql .= " AND (title LIKE ? OR author LIKE ? OR category LIKE ?)";
	$param = "%$search%";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param('sss', $param, $param, $param);
	$stmt->execute();
	$result = $stmt->get_result();
	$books = $result->fetch_all(MYSQLI_ASSOC);
	$stmt->close();
} else {
	$result = $conn->query($sql);
	$books = $result->fetch_all(MYSQLI_ASSOC);
}

$conn->close();
?>