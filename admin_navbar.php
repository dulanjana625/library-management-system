<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Library Management System</title>
	<link rel="stylesheet" href="css/style.css">
</head>

<body>
	<?php

	if (!isset($_SESSION['user_id'])) {
		header('Location: login.php');
		exit;
	}
	if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
		header('Location: index.php?msg=access_denied');
		exit;
	}
	?>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
		<div class="container-fluid">
			<a class="navbar-brand" href="admin_dashboard.php">Admin Panel</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="adminNavbar">
				<ul class="navbar-nav me-auto mb-2 mb-lg-0">
					<li class="nav-item">
						<a class="nav-link" href="admin_dashboard.php">Dashboard</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="admin_books.php">Manage Books</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="admin_users.php">Manage Users</a>
					</li>
				</ul>
				<ul class="navbar-nav ms-auto">

					<li class="nav-item">
						<a class="nav-link" href="logout.php">Logout
							(<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>
</body>

</html>