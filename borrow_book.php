<?php
session_start();
require_once "../db.php"; //

// 1. Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_GET['id'] ?? null;
$message = "";

if (!$book_id || !is_numeric($book_id)) {
    $message = "Invalid book ID.";
} else {
    try {
        // 2. Check stock and book existence
        $stmt = $pdo->prepare("SELECT quantity, book_name FROM books WHERE id = ?");
        $stmt->execute([$book_id]);
        $book = $stmt->fetch();

        if (!$book) {
            $message = "Book not found.";
        } elseif ($book['quantity'] <= 0) {
            $message = "Sorry, '{$book['book_name']}' is out of stock.";
        } else {
            // 3. Prevent duplicate borrows
            $check = $pdo->prepare("SELECT id FROM borrow_records WHERE user_id = ? AND book_id = ? AND status = 'borrowed'");
            $check->execute([$user_id, $book_id]);
            
            if ($check->fetch()) {
                $message = "You already have a borrowed copy of this book.";
            } else {
                // 4. THE FIX: Use a Transaction to store data
                $pdo->beginTransaction();

                // Insert into borrow_records (Match your HeidiSQL table name)
                $stmt1 = $pdo->prepare("INSERT INTO borrow_records (user_id, book_id, borrow_date, status) VALUES (?, ?, CURDATE(), 'borrowed')");
                $stmt1->execute([$user_id, $book_id]);

                // Update book quantity
                $stmt2 = $pdo->prepare("UPDATE books SET quantity = quantity - 1 WHERE id = ?");
                $stmt2->execute([$book_id]);

                $pdo->commit();
                $message = "Book '{$book['book_name']}' borrowed successfully!";
            }
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $message = "Database Error: " . $e->getMessage();
    }
}

// 5. Send result back to view_books.php
$_SESSION['message'] = $message;
header("Location: view_books.php");
exit();
?>