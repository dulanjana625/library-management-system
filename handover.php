<?php
session_start();
include 'config/connection.php';
include 'navbar_user.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$book_id = trim($_POST['book_id'] ?? '');
	$user_id = $_SESSION['user_id'] ?? null;

	if ($book_id && $user_id) {

		$stmt = $conn->prepare("SELECT * FROM purchases WHERE user_id=? AND book_id=? AND returned_at IS NULL");
		$stmt->bind_param("ii", $user_id, $book_id);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($result->num_rows > 0) {

			$today = date('Y-m-d');
			$upd = $conn->prepare("UPDATE purchases SET returned_at=? WHERE user_id=? AND book_id=? AND returned_at IS NULL LIMIT 1");
			$upd->bind_param("sii", $today, $user_id, $book_id);
			$upd->execute();
			$message = "Book handed over successfully!";
		} else {
			$message = "Book not found in your active purchase list.";
		}
	} else {
		$message = "Please enter a valid Book ID.";
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Library Management System</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/style.css">
</head>

<body>
	<div class="container mt-5">
		<h2>Handover Book</h2>
		<?php if ($message): ?>
			<div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
		<?php endif; ?>
		<form method="post">
			<div class="mb-3">
				<label class="form-label">Book ID</label>
				<input type="number" name="book_id" class="form-control" required>
			</div>
			<button type="submit" class="btn btn-danger">Handover</button>
			<a href="profile.php" class="btn btn-secondary">Back to Profile</a>
		</form>
	</div>
	</div></br></br></br></br>
	<?php include 'footer.php'; ?>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>