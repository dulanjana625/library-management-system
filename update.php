<?php
include 'logic/update_logic.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Library Management System</title>
	<link rel="stylesheet" href="css/style.css">
</head>

<body>
	<div class="container">
		<h1>Edit Book</h1>
		<div class="header-actions">
			<a href="index.php" class="btn btn-secondary">Back to Book Catalog</a>
		</div>
		<?php if ($error): ?>
			<div class="alert alert-error"><?php echo $error; ?></div>
		<?php endif; ?>
		<?php if ($bookFound): ?>
			<form method="POST" action="update.php" class="task-form">
				<input type="hidden" name="book_id" value="<?php echo $bookId; ?>">
				<div class="form-group">
					<label for="title">Book Title: *</label>
					<input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
				</div>
				<div class="form-group">
					<label for="author">Author:</label>
					<input type="text" id="author" name="author" value="<?php echo htmlspecialchars($author); ?>">
				</div>
				<div class="form-group">
					<label for="isbn">ISBN:</label>
					<input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($isbn); ?>">
				</div>
				<div class="form-group">
					<label for="description">Description:</label>
					<textarea id="description" name="description"
						rows="5"><?php echo htmlspecialchars($description); ?></textarea>
				</div>
				<div class="form-group">
					<label for="quantity">Quantity (Total Copies):</label>
					<input type="number" id="quantity" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>"
						min="0">
				</div>
				<div class="form-group">
					<label for="available">Quantity (Available):</label>
					<input type="number" id="available" name="available" value="<?php echo htmlspecialchars($available); ?>"
						min="0">
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-primary">Update Book</button>
				</div>
			</form>
		<?php endif; ?>
	</div>
</body>

</html>