<?php include 'logic/register_logic.php'; ?>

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
		<h1>Create an Account (Librarian)</h1> <?php if (!empty($error)): ?>
			<div class="alert alert-error"><?php echo $error; ?></div>
		<?php endif; ?>

		<form method="POST" action="register.php" class="task-form">
			<div class="form-group">
				<label for="username">Username: *</label>
				<input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>"
					required>
			</div>
			<div class="form-group">
				<label for="email">Email: *</label>
				<input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
			</div>
			<div class="form-group">
				<label for="password">Password: *</label>
				<input type="password" id="password" name="password" required>
			</div>
			<div class="form-actions">
				<button type="submit" class="btn btn-primary">Register</button>
			</div>
		</form>
		<br />
		<p>Already have an account? <a href="login.php" style="text-decoration:none;">Login here</a>.</p>
	</div>
</body>

</html>