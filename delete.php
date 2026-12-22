<?php
include '../config/connection.php';
$taskId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($taskId > 0) {
	$stmt = $conn->prepare("UPDATE tasks SET is_deleted = 1, deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND is_deleted = 0");
	$stmt->bind_param("i", $taskId);

	if ($stmt->execute()) {
		header("Location: ../index.php?status=deleted");
		exit();
	} else {
		header("Location: ../index.php?status=error_delete");
		exit();
	}

} else {
	header("Location: ../index.php");
	exit();
}
?>