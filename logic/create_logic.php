<?php
include __DIR__ . '/../config/connection.php';
check_login();

$title = $description = $author = $isbn = "";
$quantity = 1;
$error = "";
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$title = trim($_POST['title']);
	$author = trim($_POST['author']);
	$isbn = trim($_POST['isbn']);
	$description = trim($_POST['description']);
	$quantity = (int) $_POST['quantity'];
	$available = $quantity;

	if (empty($title)) {
		$error = "Book title is required!";
	} elseif ($quantity < 0) {
		$error = "Quantity cannot be negative.";
	} else {

		$stmt = $conn->prepare("INSERT INTO books (user_id, title, author, isbn, description, quantity, available) VALUES (?, ?, ?, ?, ?, ?, ?)");
		$stmt->bind_param("issssii", $user_id, $title, $author, $isbn, $description, $quantity, $available);

		if ($stmt->execute()) {
			header("Location: admin_books.php?status=created");
			exit();
		} else {
			$error = "Error: " . $stmt->error;
		}

		$stmt->close();
	}
}

$conn->close();
?>