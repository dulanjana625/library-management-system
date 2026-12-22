<?php include 'logic/admin_books_logic.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Library Management System</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/style.css">
</head>

<body></br>
	<div class="container mt-5">
		<div class="d-flex justify-content-between align-items-center mb-5">
			<h2>Manage Books</h2>
			<a href="create.php" class="btn btn-success">Add New Book</a>
		</div>

		<table class="table table-striped table-hover">
			<thead class="table-dark">
				<tr>
					<th>Title</th>
					<th>Author</th>
					<th>Qty (Total)</th>
					<th>Qty (Avail)</th>
					<th>Status</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($books)): ?>
					<tr>
						<td colspan="6" class="text-center">No books found.</td>
					</tr>
				<?php else: ?>
					<?php foreach ($books as $book): ?>
						<tr class="<?php echo $book['is_deleted'] ? 'text-muted' : ''; ?>">
							<td><?php echo htmlspecialchars($book['title']); ?></td>
							<td><?php echo htmlspecialchars($book['author']); ?></td>
							<td><?php echo $book['quantity']; ?></td>
							<td><?php echo $book['available']; ?></td>
							<td>
								<?php if ($book['is_deleted']): ?>
									<span class="badge bg-danger">Deleted</span>
								<?php else: ?>
									<span class="badge bg-success">Active</span>
								<?php endif; ?>
							</td>
							<td>
								<a href="update.php?id=<?php echo $book['id']; ?>"
									class="btn btn-sm btn-outline-primary">Edit</a>

								<?php if (!$book['is_deleted']): ?>
									<a href="logic/delete_logic.php?id=<?php echo $book['id']; ?>"
										class="btn btn-sm btn-outline-danger"
										onclick="return confirm('Are you sure you want to delete this book?');">
										Delete
									</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php include 'footer.php'; ?>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>