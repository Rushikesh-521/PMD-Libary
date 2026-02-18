<?php
session_start();
require_once "../db.php"; //

// Access Control: Ensure only students can enter
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

// Handle the borrow success/error message passed from borrow_book.php
$message = $_SESSION['message'] ?? "";
unset($_SESSION['message']);

try {
    // Fetch only books that are in stock
    $stmt = $pdo->query("SELECT * FROM books WHERE quantity > 0 ORDER BY book_name ASC");
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error loading books: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse Books - PMD Library</title>
    <style>
        :root { --primary: #002147; --secondary: #0056b3; --light: #f4f6f9; --text: #333; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background: var(--light); min-height: 100vh; }

        /* Sidebar - Matches Dashboard and Admin style */
        .sidebar { width: 250px; background: var(--primary); color: white; padding: 20px; position: sticky; top: 0; height: 100vh; }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 30px; border-bottom: 1px solid #ffffff33; padding-bottom: 10px; }
        .sidebar a { display: block; color: #adb5bd; text-decoration: none; padding: 12px; border-radius: 5px; margin-bottom: 5px; transition: 0.3s; }
        .sidebar a:hover { background: var(--secondary); color: white; }
        .sidebar a.active { background: var(--secondary); color: white; }

        /* Main Content Area */
        .content { flex: 1; padding: 30px; }
        .content h1 { color: var(--primary); margin-bottom: 10px; }
        
        /* Table Styling */
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; color: var(--primary); text-align: left; padding: 15px; border-bottom: 2px solid #dee2e6; }
        td { padding: 15px; border-bottom: 1px solid #dee2e6; color: #444; }
        tr:hover { background-color: #f1f4f8; }
        
        /* Borrow Button Styling */
        .btn-borrow { background: var(--secondary); color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold; transition: 0.3s; }
        .btn-borrow:hover { background: var(--primary); }
        
        /* Alert Messages */
        .msg { padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: 500; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>PMD Library</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="view_books.php" class="active">Browse Books</a>
    <a href="my_books.php">My Borrowed Books</a>
    <a href="../logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>

<div class="content">
    <h1>Available Books</h1>
    <p style="color: #666; margin-bottom: 20px;">Explore our collection and borrow books instantly for your studies.</p>

    <?php if ($message): ?>
        <div class="msg <?= (strpos($message, 'successfully') !== false) ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Available Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #888;">No books currently available in the library.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($book['book_name']) ?></strong></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td>₹<?= htmlspecialchars($book['price']) ?></td>
                        <td><?= htmlspecialchars($book['quantity']) ?> Units</td>
                        <td>
                            <a href="borrow_book.php?id=<?= $book['id'] ?>" class="btn-borrow" 
                               onclick="return confirm('Are you sure you want to borrow \'<?= addslashes($book['book_name']) ?>\'?')">Borrow</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>