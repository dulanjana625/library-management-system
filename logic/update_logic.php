<?php
include __DIR__ . '/../config/connection.php';
check_login(); 
$user_id = $_SESSION['user_id'];
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0);
$title = $description = $author = $isbn = "";
$quantity = $available = 0;
$error = "";
$bookFound = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $description = trim($_POST['description']);
    $quantity = (int)$_POST['quantity'];
    $available = (int)$_POST['available'];

    if (empty($title)) {
        $error = "Book title is required!";
        $bookFound = true; 
    } elseif ($available > $quantity) {
        $error = "Available copies cannot be more than the total quantity.";
        $bookFound = true;
    } elseif ($quantity < 0 || $available < 0) {
         $error = "Quantity and Available cannot be negative.";
         $bookFound = true;
    } else {
        $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, isbn = ?, description = ?, quantity = ?, available = ? WHERE id = ? AND user_id = ? AND is_deleted = 0");
        $stmt->bind_param("ssssiiii", $title, $author, $isbn, $description, $quantity, $available, $bookId, $user_id);

        if ($stmt->execute()) {
            header("Location: admin_books.php?status=updated");
            exit();
        } else {
            $error = "Error updating book: " . $stmt->error;
            $bookFound = true; 
        }
        $stmt->close();
    }
} elseif ($bookId > 0) {
    $stmt = $conn->prepare("SELECT id, title, author, isbn, description, quantity, available FROM books WHERE id = ? AND user_id = ? AND is_deleted = 0");
    $stmt->bind_param("ii", $bookId, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $book = $result->fetch_assoc();
        $title = $book['title'];
        $author = $book['author'];
        $isbn = $book['isbn'];
        $description = $book['description'];
        $quantity = $book['quantity'];
        $available = $book['available'];
        $bookFound = true;
    } else {
        $error = "Book not found or you don't have permission to edit it.";
    }
    $stmt->close();
} else {
    $error = "Invalid book ID provided.";
}

$conn->close();
?>