<?php
session_start();
require_once "../db.php";

// Access Control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_GET['id'] ?? null;

if ($book_id) {
    try {
        // Start transaction to ensure both updates happen together
        $pdo->beginTransaction();

        // 1. Update status to 'returned' in borrow_records
        $stmt = $pdo->prepare("UPDATE borrow_records SET status = 'returned' WHERE user_id = ? AND book_id = ? AND status = 'borrowed' LIMIT 1");
        $stmt->execute([$user_id, $book_id]);

        // 2. Increase the book quantity back in the books table
        $stmt2 = $pdo->prepare("UPDATE books SET quantity = quantity + 1 WHERE id = ?");
        $stmt2->execute([$book_id]);

        $pdo->commit();
        $_SESSION['message'] = "Book returned successfully! Stock updated.";
    } catch (Exception $e) {
        // Rollback if anything goes wrong
        $pdo->rollBack();
        $_SESSION['message'] = "Error returning book: " . $e->getMessage();
    }
}

// Redirect back to the history page
header("Location: my_books.php");
exit();
?>