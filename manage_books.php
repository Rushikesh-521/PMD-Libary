<?php
session_start();
require_once "../db.php";

// Access Control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";
try {
    $stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC");
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    $message = "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Books - PMD Library</title>
    <style>
        :root { --primary: #002147; --secondary: #0056b3; --light: #f4f6f9; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background: var(--light); min-height: 100vh; }

        /* Sidebar inherited from Dashboard */
        .sidebar { width: 250px; background: var(--primary); color: white; padding: 20px; }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 30px; border-bottom: 1px solid #ffffff33; padding-bottom: 10px; }
        .sidebar a { display: block; color: #adb5bd; text-decoration: none; padding: 12px; border-radius: 5px; margin-bottom: 5px; }
        .sidebar a:hover { background: var(--secondary); color: white; }
        .sidebar a.active { background: var(--secondary); color: white; }

        /* Table Styles */
        .content { flex: 1; padding: 30px; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; color: var(--primary); text-align: left; padding: 15px; border-bottom: 2px solid #dee2e6; }
        td { padding: 15px; border-bottom: 1px solid #dee2e6; color: #444; }
        tr:hover { background-color: #f1f4f8; }

        .btn-add { background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; float: right; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 0.85rem; font-weight: bold; }
        .badge-stock { background: #e2f0e6; color: #28a745; }
        .badge-out { background: #fbe9e9; color: #dc3545; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>PMD Library</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_books.php" class="active">Manage Books</a>
    <a href="add_book.php">Add New Book</a>
    <a href="view_borrowed.php">Borrowed Records</a>
    <a href="../logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>

<div class="content">
    <div style="margin-bottom: 20px; overflow: hidden;">
        <h1 style="display: inline-block;">Inventory Management</h1>
        <a href="add_book.php" class="btn-add">+ Add New Book</a>
    </div>

    <?php if ($message): ?>
        <p style="color:red;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= htmlspecialchars($book['id']) ?></td>
                    <td><strong><?= htmlspecialchars($book['book_name']) ?></strong></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td>₹<?= htmlspecialchars($book['price']) ?></td>
                    <td><?= htmlspecialchars($book['quantity']) ?></td>
                    <td>
                        <?php if ($book['quantity'] > 0): ?>
                            <span class="badge badge-stock">In Stock</span>
                        <?php else: ?>
                            <span class="badge badge-out">Out of Stock</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>