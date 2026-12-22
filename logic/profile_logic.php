<?php

session_start();
if (!isset($_SESSION['username'])) {
	header('Location: login.php');
	exit;
}


$mysqli = new mysqli('localhost', 'root', '', 'library_manager');
if ($mysqli->connect_error) {
	die('DB connect error: ' . $mysqli->connect_error);
}

$message = '';

$stmt = $mysqli->prepare("SELECT id, username, email FROM users WHERE id = ?");
$stmt->bind_param('s', $_SESSION['username']);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc() ?: [];
$stmt->close();

$recentBooks = [];
if (!empty($user['id'])) {
	$stmt = $mysqli->prepare(
		"SELECT b.title, b.author, p.purchased_at
         FROM purchases p
         JOIN books b ON p.book_id = b.id
         WHERE p.user_id = ?
         ORDER BY p.purchased_at DESC
         LIMIT 5"
	);
	$stmt->bind_param('i', $user['id']);
	$stmt->execute();
	$recentBooks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
	$stmt->close();
}

$lateBooks = [];
if (!empty($user['id'])) {
	$stmt = $mysqli->prepare(
		"SELECT b.title, p.due_date, p.returned_at,
            CASE
                WHEN p.returned_at IS NULL AND p.due_date < CURDATE() THEN DATEDIFF(CURDATE(), p.due_date)
                WHEN p.returned_at > p.due_date THEN DATEDIFF(p.returned_at, p.due_date)
                ELSE 0
            END AS days_late
         FROM purchases p
         JOIN books b ON p.book_id = b.id
         WHERE p.user_id = ?
           AND (
                (p.returned_at IS NULL AND p.due_date < CURDATE())
                OR (p.returned_at IS NOT NULL AND p.returned_at > p.due_date)
           )
         ORDER BY days_late DESC"
	);
	$stmt->bind_param('i', $user['id']);
	$stmt->execute();
	$lateBooks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
	$stmt->close();
}

$mysqli->close();
?>