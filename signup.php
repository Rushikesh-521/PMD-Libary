<?php
session_start(); // Start session
require_once "db.php"; // Include PDO connection

$message = "";

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'] ?? 'student'; // Default to student if not set

    // Validation
    if (empty($name) || empty($email) || empty($_POST['password'])) {
        $message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    } elseif (strlen($_POST['password']) < 6) {
        $message = "Password must be at least 6 characters!";
    } elseif (!in_array($role, ['student', 'admin'])) {
        $message = "Invalid role selected!";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = "Email already registered!";
        } else {
            // Insert user
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $password, $role]);
            header("Location: login.php");
            exit();
        }
    }
}
?>

<link rel="stylesheet" href="assets/style.css">

<div class="container">
    <h2>Register</h2>

    <?php if ($message != "") { ?>
        <p style="color:red; text-align:center;"><?= htmlspecialchars($message) ?></p>
    <?php } ?>

    <form method="POST">
        <div class="input-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="input-group">
            <label>Role</label>
            <select name="role">
                <option value="student" <?= ($_POST['role'] ?? '') == 'student' ? 'selected' : '' ?>>Student</option>
                <option value="admin" <?= ($_POST['role'] ?? '') == 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>

        <button name="register">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>