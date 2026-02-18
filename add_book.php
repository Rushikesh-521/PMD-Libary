<?php
session_start();
require_once "../db.php";

// Access Control: Ensure only Admin can add books
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";
$msg_type = "";

// Process the form when "Add Book" button is clicked
if (isset($_POST['add_book'])) {
    $book_name = trim($_POST['book_name']);
    $author = trim($_POST['author']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    if (empty($book_name) || empty($author) || empty($price) || empty($quantity)) {
        $message = "All fields are required!";
        $msg_type = "error";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO books (book_name, author, price, quantity, created_at) VALUES (?, ?, ?, ?, NOW())");
            if ($stmt->execute([$book_name, $author, $price, $quantity])) {
                $message = "Book '$book_name' added successfully!";
                $msg_type = "success";
            } else {
                $message = "Failed to add book.";
                $msg_type = "error";
            }
        } catch (PDOException $e) {
            $message = "Database Error: " . $e->getMessage();
            $msg_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book - PMD Library Admin</title>
    <style>
        :root { --primary: #002147; --secondary: #0056b3; --light: #f4f6f9; --text: #333; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        
        body { display: flex; background: var(--light); min-height: 100vh; }

        /* Sidebar Navigation - Matches Dashboard */
        .sidebar { width: 250px; background: var(--primary); color: white; padding: 20px; position: sticky; top: 0; height: 100vh; }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 30px; border-bottom: 1px solid #ffffff33; padding-bottom: 10px; }
        .sidebar a { display: block; color: #adb5bd; text-decoration: none; padding: 12px; border-radius: 5px; margin-bottom: 5px; transition: 0.3s; }
        .sidebar a:hover { background: var(--secondary); color: white; }
        .sidebar a.active { background: var(--secondary); color: white; }

        /* Main Content */
        .content { flex: 1; padding: 40px; display: flex; flex-direction: column; align-items: center; }
        .header { width: 100%; max-width: 500px; margin-bottom: 30px; text-align: left; }
        
        /* Form Card */
        .form-card { background: white; width: 100%; max-width: 500px; padding: 35px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .form-card h2 { margin-bottom: 25px; color: var(--primary); font-size: 1.5rem; text-align: center; }

        label { display: block; font-weight: 600; margin-bottom: 8px; color: #555; font-size: 0.9rem; }
        input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; transition: 0.3s; }
        input:focus { border-color: var(--secondary); outline: none; box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1); }

        .btn-add { width: 100%; padding: 14px; background: var(--primary); color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 1rem; transition: 0.3s; }
        .btn-add:hover { background: var(--secondary); transform: translateY(-1px); }
        
        /* Messages */
        .msg { padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-size: 0.9rem; font-weight: 500; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .footer-link { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; font-size: 0.9rem; }
        .footer-link:hover { color: var(--secondary); }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>PMD Library</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_books.php">Manage Books</a>
    <a href="add_book.php" class="active">Add New Book</a>
    <a href="view_borrowed.php">Borrowed Records</a>
    <a href="view_enquiries.php">Student Enquiries</a>
    <a href="../logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>

<div class="content">
    <div class="header">
        <h1>Inventory Management</h1>
        <p style="color: #666;">Add new titles to the library collection.</p>
    </div>

    <div class="form-card">
        <h2>Add Book Details</h2>

        <?php if ($message): ?>
            <div class="msg <?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Book Name</label>
            <input type="text" name="book_name" placeholder="e.g. Shriman Yogi" required>

            <label>Author</label>
            <input type="text" name="author" placeholder="e.g. Ranjit Desai" required>

            <label>Price (₹)</label>
            <input type="number" step="0.01" name="price" placeholder="0.00" required>

            <label>Stock Quantity</label>
            <input type="number" name="quantity" placeholder="Number of copies" required>

            <button type="submit" name="add_book" class="btn-add">Confirm & Add Book</button>
        </form>
        
        <a href="dashboard.php" class="footer-link">← Return to Dashboard</a>
    </div>
</div>

</body>
</html>