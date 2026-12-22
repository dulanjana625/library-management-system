<?php
include 'logic/index_logic.php';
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
	<?php include 'navbar_user.php'; ?></br>
	<div class="container mt-5" id="catalog">
		<h2>Book Catalog</h2></br>
		<form method="get" class="mb-3">
			<input type="text" name="search" class="form-control" placeholder="Search by title, author, or category"
				value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
		</form>
		<table class="table table-striped">
			<thead>
				<tr>
					<th>Category</th>
					<th>Title</th>
					<th>Author</th>
					<th>Available</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($books as $book): ?>
					<tr>
						<td><?php echo htmlspecialchars($book['category'] ?? ''); ?></td>
						<td><?php echo htmlspecialchars($book['title']); ?></td>
						<td><?php echo htmlspecialchars($book['author']); ?></td>
						<td>
							<span class="badge bg-<?php echo $book['available'] > 0 ? 'success' : 'danger'; ?>">
								<?php echo $book['available']; ?>
							</span>
						</td>
						<td>
							<?php if ($book['available'] > 0): ?>
								<form action="request_book.php" method="post" style="display:inline;">
									<input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
									<button type="submit" class="btn btn-success btn-sm">Request Book</button>
								</form>
							<?php else: ?>
								<span class="badge bg-secondary">Not Available</span>
							<?php endif; ?>
							<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
								<a href="update.php?id=<?php echo $book['id']; ?>"
									class="btn btn-sm btn-outline-primary">Edit</a>
								<a href="logic/delete_logic.php?id=<?php echo $book['id']; ?>"
									class="btn btn-sm btn-outline-danger">Delete</a>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</body><br><br><br><br>
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>