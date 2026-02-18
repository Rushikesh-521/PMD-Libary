<?php
session_start();
require_once "db.php"; //

$message = "";
$status = "";

if (isset($_POST['reset_password'])) {
    $email = trim($_POST['email']);
    $new_password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($email) || empty($new_password)) {
        $message = "All fields are required!";
        $status = "error";
    } elseif ($new_password !== $confirm_password) {
        $message = "Passwords do not match!";
        $status = "error";
    } elseif (strlen($new_password) < 6) {
        $message = "Password must be at least 6 characters!";
        $status = "error";
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            // Update password in DB using secure hashing
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
            
            if ($update->execute([$hashedPassword, $email])) {
                $message = "Password updated successfully! <a href='login.php'>Login here</a>";
                $status = "success";
            } else {
                $message = "Failed to update password.";
                $status = "error";
            }
        } else {
            $message = "Email not found in our records.";
            $status = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - PMD Library</title>
    <style>
        body { font-family: Arial; background: #002147; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 8px; width: 350px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
        h2 { text-align: center; color: #002147; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #002147; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .msg { text-align: center; margin-bottom: 15px; font-size: 0.9rem; }
        .error { color: red; }
        .success { color: green; }
        .back-link { display: block; text-align: center; margin-top: 15px; font-size: 0.8rem; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>Reset Password</h2>
    
    <?php if ($message): ?>
        <div class="msg <?= $status ?>"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Registered Email" required>
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
        <button type="submit" name="reset_password">Update Password</button>
    </form>

    <a href="login.php" class="back-link">Back to Login</a>
</div>

</body>
</html>