<?php
include __DIR__ . '/../config/connection.php';
check_login();
$user_id = $_SESSION['user_id'];
$bookId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($bookId > 0) {
	$stmt = $conn->prepare("UPDATE books SET is_deleted = 1, deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND user_id = ? AND is_deleted = 0");
	$stmt->bind_param("ii", $bookId, $user_id);

	if ($stmt->execute()) {
		header("Location: ../index.php?status=deleted");
		exit();
	} else {
		header("Location: ../index.php?status=error_delete");
		exit();
	}

	$stmt->close();
} else {
	header("Location: ../index.php");
	exit();
}

$conn->close();
?>