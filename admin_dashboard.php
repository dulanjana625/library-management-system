<?php

include 'config/connection.php';
include 'admin_navbar.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Library Management System</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/style.css">
	<style>
	
	</style>
</head>

<body>
	<div class="container">
		<div class="dashboard-header">
			<h2>Admin Dashboard</h2>
			<p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>. Use the navigation to
				manage the library.</p>
		</div>
		<div class="row justify-content-center g-4">
			<div class="col-md-4">
				<div class="card h-100">
					<div class="card-body d-flex flex-column">
						<h5 class="card-title">Manage Books</h5>
						<p class="card-text flex-grow-1">View, add, edit, and delete book entries in the catalog.</p>
						<a href="admin_books.php" class="btn btn-primary mt-auto">Go to Books</a>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card h-100">
					<div class="card-body d-flex flex-column">
						<h5 class="card-title">Manage Users</h5>
						<p class="card-text flex-grow-1">View all registered users and their roles.</p>
						<a href="admin_users.php" class="btn btn-primary mt-auto">Go to Users</a>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card h-100">
					<div class="card-body d-flex flex-column">
						<h5 class="card-title">Add New Book</h5>
						<p class="card-text flex-grow-1">Quickly add a new book to the library inventory.</p>
						<a href="create.php" class="btn btn-success mt-auto">Add Book</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php include 'footer.php'; ?>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>