<?php

include __DIR__ . '/../config/connection.php';
include __DIR__ . '/../admin_navbar.php';
$books = [];

$sql = "SELECT * FROM books ORDER BY is_deleted ASC, title ASC";
$result = $conn->query($sql);

if ($result) {
    $books = $result->fetch_all(MYSQLI_ASSOC);
}
$conn->close();
?>