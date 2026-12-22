<?php include 'logic/admin_users_logic.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Library Management System</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/style.css">
</head>
<body></body></br>
	<div class="container mt-5">
		<h2>Manage Users</h2></br>
		<table class="table table-striped table-hover">
			<thead class="table-dark">
				<tr>
					<th>ID</th>
					<th>Username</th>
					<th>Email</th>
					<th>Role</th>
					<th>Registered On</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($users)): ?>
					<tr>
						<td colspan="5" class="text-center">No users found.</td>
					</tr>
				<?php else: ?>
					<?php foreach ($users as $user): ?>
						<tr>
							<td><?php echo $user['id']; ?></td>
							<td><?php echo htmlspecialchars($user['username']); ?></td>
							<td><?php echo htmlspecialchars($user['email']); ?></td>
							<td>
								<span class="badge bg-<?php echo $user['role'] === 'admin' ? 'success' : 'secondary'; ?>">
									<?php echo htmlspecialchars($user['role']); ?>
								</span>
							</td>
							<td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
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