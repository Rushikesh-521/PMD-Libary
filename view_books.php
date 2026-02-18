<?php
session_start();
require_once "../db.php"; //

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // Joining borrow_records with books to get names and authors
    $stmt = $pdo->prepare("
        SELECT b.book_name, b.author, br.borrow_date, br.status 
        FROM borrow_records br
        JOIN books b ON br.book_id = b.id
        WHERE br.user_id = ?
        ORDER BY br.borrow_date DESC
    ");
    $stmt->execute([$user_id]);
    $myBooks = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Books - PMD Library</title>
    <style>
        :root { --primary: #002147; --secondary: #0056b3; --light: #f4f6f9; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background: var(--light); min-height: 100vh; }
        .sidebar { width: 250px; background: var(--primary); color: white; padding: 20px; }
        .sidebar a { display: block; color: #adb5bd; text-decoration: none; padding: 12px; border-radius: 5px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: var(--secondary); color: white; }
        .content { flex: 1; padding: 30px; }
        .table-container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; color: var(--primary); text-align: left; padding: 15px; border-bottom: 2px solid #dee2e6; }
        td { padding: 15px; border-bottom: 1px solid #dee2e6; }
        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; background: #e2f0e6; color: #28a745; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>PMD Library</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="view_books.php">Browse Books</a>
    <a href="my_books.php" class="active">My Borrowed Books</a>
    <a href="../logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>
<div class="content">
    <h1>My Borrowing History</h1>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Date Borrowed</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($myBooks)): ?>
                    <tr><td colspan="4" style="text-align:center;">No books borrowed yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($myBooks as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['book_name']) ?></strong></td>
                        <td><?= htmlspecialchars($row['author']) ?></td>
                        <td><?= date("d M, Y", strtotime($row['borrow_date'])) ?></td>
                        <td><span class="status-badge"><?= htmlspecialchars($row['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>