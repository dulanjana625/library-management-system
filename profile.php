<?php

include 'logic/profile_logic.php';
include 'navbar_user.php';
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<title>Library Management System</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
	<div class="container mt-5"></br>
		<h2>Manage Profile</h2>
		<?php if (!empty($message)): ?>
			<div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
		<?php endif; ?>

		<div class="row">
			<div class="col-md-6">
				<form action="logic/update_profile.php" method="post">
					<input type="hidden" name="user_id"
						value="<?php echo isset($user['id']) ? intval($user['id']) : ''; ?>">
					<div class="mb-3">
						<label class="form-label">Username</label>
						<input name="username" class="form-control"
							value="<?php echo isset($user['username']) ? htmlspecialchars($user['username']) : ''; ?>">
					</div>
					<div class="mb-3">
						<label class="form-label">Email</label>
						<input name="email" type="email" class="form-control"
							value="<?php echo isset($user['email']) ? htmlspecialchars($user['email']) : ''; ?>">
					</div>
					<div class="mb-3">
						<label class="form-label">New password (leave blank to keep)</label>
						<input name="password" type="password" class="form-control">
					</div>
					<button class="btn btn-primary" type="submit">Update Profile</button>
				</form>
				<hr>
				<h5>Account Info</h5>
				<p>Lic. expiry:
					<strong><?php echo isset($user['license_expiry']) ? htmlspecialchars($user['license_expiry']) : 'N/A'; ?></strong>
				</p>
			</div>
		</div>
	</div>
	<?php include 'footer.php'; ?>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>