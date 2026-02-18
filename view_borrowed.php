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
    // Enhanced query to join user and book details
    $query = "
        SELECT 
            u.name as student_name, 
            b.book_name, 
            br.borrow_date, 
            br.status 
        FROM borrow_records br
        JOIN users u ON br.user_id = u.id
        JOIN books b ON br.book_id = b.id
        ORDER BY br.borrow_date DESC
    ";
    $stmt = $pdo->query($query);
    $borrows = $stmt->fetchAll();
} catch (PDOException $e) {
    $message = "Error loading records: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borrowed Records - PMD Library</title>
    <style>
        :root { --primary: #002147; --secondary: #0056b3; --light: #f4f6f9; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background: var(--light); min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 250px; background: var(--primary); color: white; padding: 20px; }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 30px; border-bottom: 1px solid #ffffff33; padding-bottom: 10px; }
        .sidebar a { display: block; color: #adb5bd; text-decoration: none; padding: 12px; border-radius: 5px; margin-bottom: 5px; }
        .sidebar a:hover { background: var(--secondary); color: white; }
        .sidebar a.active { background: var(--secondary); color: white; }

        /* Main Content */
        .content { flex: 1; padding: 30px; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; color: var(--primary); text-align: left; padding: 15px; border-bottom: 2px solid #dee2e6; }
        td { padding: 15px; border-bottom: 1px solid #dee2e6; color: #444; }
        
        .status-badge { 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 0.85rem; 
            font-weight: bold;
            text-transform: capitalize;
        }
        .status-borrowed { background: #fff4e5; color: #b7791f; }
        .status-returned { background: #e2f0e6; color: #28a745; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>PMD Library</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_books.php">Manage Books</a>
    <a href="add_book.php">Add New Book</a>
    <a href="view_borrowed.php" class="active">Borrowed Records</a>
    <a href="../logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>

<div class="content">
    <h1>Borrowing History</h1>
    <p style="color: #666; margin-bottom: 20px;">Tracking all issued books and student activity.</p>

    <?php if ($message): ?>
        <p style="color:red;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Book Title</th>
                    <th>Date Issued</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($borrows)): ?>
                    <tr><td colspan="4" style="text-align:center;">No borrowing records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($borrows as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['student_name']) ?></strong></td>
                        <td><?= htmlspecialchars($row['book_name']) ?></td>
                        <td><?= date("M d, Y", strtotime($row['borrow_date'])) ?></td>
                        <td>
                            <span class="status-badge <?= $row['status'] === 'borrowed' ? 'status-borrowed' : 'status-returned' ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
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