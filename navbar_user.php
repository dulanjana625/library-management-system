<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Library Management System</title>
	<link rel="stylesheet" href="css/style.css">
</head>

<body>

	<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
		<div class="container-fluid">
			<a class="navbar-brand" href="index.php">Library Manager</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav ms-auto">
					<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="catalog.php">Find Book</a></li>
				</ul>
				<div class="nav-item dropdown ms-3">
					<a class="nav-link dropdown-toggle text-warning" href="#" id="profileDropdown" role="button"
						data-bs-toggle="dropdown" aria-expanded="false">
						Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>
					</a>
					<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
						<li><a class="dropdown-item" href="profile.php">Manage Profile</a></li>
						<li><a class="dropdown-item" href="purchase_history.php">Purchase History</a></li>
						<a class="dropdown-item" href="handover.php">Handover Book</a>
						<li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
					</ul>
				</div>
			</div>
		</div>
	</nav>
</body>

</html>