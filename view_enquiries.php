<?php
session_start();
require_once "../db.php";

// Check if user is logged in and is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all student enquiries from the database
try {
    $stmt = $pdo->query("SELECT * FROM enquiries ORDER BY submitted_at DESC");
    $enquiries = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching enquiries: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Enquiries - Admin</title>
    <style>
        :root { --primary: #002147; --secondary: #0056b3; --light: #f4f6f9; --text: #333; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { display: flex; background: var(--light); min-height: 100vh; }

        /* Sidebar Navigation */
        .sidebar { width: 250px; background: var(--primary); color: white; padding: 20px; }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 30px; border-bottom: 1px solid #ffffff33; padding-bottom: 10px; }
        .sidebar a { display: block; color: #adb5bd; text-decoration: none; padding: 12px; border-radius: 5px; margin-bottom: 5px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: var(--secondary); color: white; }

        /* Main Content Area */
        .content { flex: 1; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }

        /* Enquiry Table Styling */
        .table-container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f8f9fa; color: var(--primary); text-align: left; padding: 15px; border-bottom: 2px solid #dee2e6; }
        td { padding: 15px; border-bottom: 1px solid #dee2e6; color: #555; vertical-align: top; }
        tr:hover { background: #f1f4f8; }
        
        .no-data { text-align: center; padding: 30px; color: #888; }
        .date-col { font-size: 0.85rem; color: #777; white-space: nowrap; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>PMD Library</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_books.php">Manage Books</a>
    <a href="add_book.php">Add New Book</a>
    <a href="view_borrowed.php">Borrowed Records</a>
    <a href="view_enquiries.php" class="active">Student Enquiries</a>
    <a href="../logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>

<div class="content">
    <div class="header">
        <h1>Student Enquiries</h1>
        <span><?= date("D, d M Y") ?></span>
    </div>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($enquiries)): ?>
                    <tr>
                        <td colspan="5" class="no-data">No enquiries found in the database.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($enquiries as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                        <td class="date-col"><?= date("M d, Y H:i", strtotime($row['submitted_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>