<?php
session_start();
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
	header('Location: login.php');
	exit;
}
$mysqli = new mysqli('localhost', 'root', '', 'library_manager');
if ($mysqli->connect_error)
	die('DB error');

$user_id = $_SESSION['user_id'];
$book_id = intval($_POST['book_id']);
$due_date = date('Y-m-d', strtotime('+14 days'));

$stmt = $mysqli->prepare("INSERT INTO purchases (user_id, book_id, due_date) VALUES (?, ?, ?)");
$stmt->bind_param('iis', $user_id, $book_id, $due_date);
$stmt->execute();
$stmt->close();

$mysqli->query("UPDATE books SET available = available - 1 WHERE id = $book_id");

header('Location: index.php?msg=Book requested successfully');
exit;
?>

<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
	<a href="update.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
	<a href="logic/delete_logic.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-danger">Delete</a>
<?php endif; ?>

<form method="get" class="mb-3">
	<input type="text" name="search" class="form-control" placeholder="Search by title, author, or category">
</form>

<?php if ($book['available'] > 0): ?>
	<form action="request_book.php" method="post" style="display:inline;">
		<input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
		<button type="submit" class="btn btn-success btn-sm">Request Book</button>
	</form>
<?php else: ?>
	<span class="badge bg-secondary">Not Available</span>
<?php endif; ?>
<?php
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM books WHERE is_deleted = 0";
if ($search) {
	$sql .= " AND (title LIKE ? OR author LIKE ? OR category LIKE ?)";
	$param = "%$search%";
	$stmt = $mysqli->prepare($sql);
	$stmt->bind_param('sss', $param, $param, $param);
	$stmt->execute();
	$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
	$stmt->close();
} else {
	$books = $mysqli->query($sql)->fetch_all(MYSQLI_ASSOC);
}
?>

<?php foreach ($books as $book): ?>
	<tr>
		<td><?php echo htmlspecialchars($book['category']); ?></td>
		<td><?php echo htmlspecialchars($book['title']); ?></td>
		<td><?php echo htmlspecialchars($book['author']); ?></td>
		
	</tr>
<?php endforeach; ?>