<?php
session_start();

date_default_timezone_set('Asia/Colombo');


define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_manager');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);


if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}


$conn->set_charset("utf8");


function check_login()
{
	if (!isset($_SESSION['user_id'])) {
		header("Location: login.php");
		exit();
	}
}
?>