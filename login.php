<?php include 'logic/login_logic.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Library Management System</title>
	<link rel="stylesheet" href="css/style.css">
</head>

<body>
	<div class="container ">
		<h1>Login</h1>

		<?php if (isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
			<div class="alert alert-success">Registration successful! Please login.</div>
		<?php endif; ?>

		<?php if (!empty($error)): ?>
			<div class="alert alert-error"><?php echo $error; ?></div>
		<?php endif; ?>

		<form method="POST" action="login.php" class="task-form">
			<div class="form-group">
				<label for="username">Username or Email: *</label>
				<input type="text" id="username" name="username" required>
			</div>
			<div class="form-group">
				<label for="password">Password: *</label>
				<input type="password" id="password" name="password" required>
			</div>
			<div class="form-actions">
				<button type="submit" class="btn btn-primary">Login</button>
			</div>
		</form>
		<br />
		<p>Don't have an account? <a href="register.php" style="text-decoration:none;">Register here</a>.</p>
	</div>
</body>

</html>