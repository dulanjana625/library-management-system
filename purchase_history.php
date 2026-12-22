<?php
session_start();
if (!isset($_SESSION['username'])) {
	header('Location: login.php');
	exit;
}
include 'navbar_user.php';
$mysqli = new mysqli('localhost', 'root', '', 'library_manager');
if ($mysqli->connect_error)
	die('DB error');


$stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param('s', $_SESSION['username']);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

$recentBooks = [];
if ($user) {
	$stmt = $mysqli->prepare(
		"SELECT b.title, b.author, p.purchased_at
         FROM purchases p
         JOIN books b ON p.book_id = b.id
         WHERE p.user_id = ?
         ORDER BY p.purchased_at DESC
         LIMIT 10"
	);
	$stmt->bind_param('i', $user['id']);
	$stmt->execute();
	$recentBooks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
	$stmt->close();
}
$mysqli->close();
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<title>Library Management System</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body></br>
	<div class="container mt-5">
		<h2>My Purchase History</h2></br>
		<?php if (!empty($recentBooks)): ?>
			<ul class="list-group">
				<?php foreach ($recentBooks as $b): ?>
					<li class="list-group-item">
						<strong><?php echo htmlspecialchars($b['title']); ?></strong><br>
						<?php echo htmlspecialchars($b['author']); ?> — <?php echo htmlspecialchars($b['purchased_at']); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else: ?>
			<p>No recent purchases found.</p>
		<?php endif; ?>

	</div></br></br></br></br>
	<?php include 'footer.php'; ?>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>