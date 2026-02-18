<?php
session_start();
require_once "db.php";

$message = "";
$msg_type = "";

// Auto-redirect if already logged in
if (isset($_SESSION['role'])) {
    header("Location: " . $_SESSION['role'] . "/dashboard.php");
    exit();
}

/* ================= ENQUIRY FORM LOGIC ================= */
if (isset($_POST['submit_enquiry'])) {
    $fname = trim($_POST['full_name']);
    $femail = trim($_POST['email']);
    $fphone = trim($_POST['phone']);
    $fmsg = trim($_POST['message']);

    if (!empty($fname) && !empty($femail) && !empty($fmsg)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO enquiries (full_name, email, phone, message) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$fname, $femail, $fphone, $fmsg])) {
                $message = "Enquiry submitted successfully!";
                $msg_type = "success";
            }
        } catch (PDOException $e) {
            $message = "Submission error: " . $e->getMessage();
            $msg_type = "error";
        }
    }
}

/* ================= REGISTER LOGIC ================= */
if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password_raw = $_POST['password'];
    $role = $_POST['role'] ?? 'student';

    if (empty($name) || empty($email) || empty($password_raw)) {
        $message = "All fields are required!";
        $msg_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
        $msg_type = "error";
    } elseif (strlen($password_raw) < 6) {
        $message = "Password must be at least 6 characters!";
        $msg_type = "error";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $message = "Email already registered!";
            $msg_type = "error";
        } else {
            $hashedPassword = password_hash($password_raw, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashedPassword, $role])) {
                $message = "Registration successful! Please login.";
                $msg_type = "success";
            } else {
                $message = "Registration failed!";
                $msg_type = "error";
            }
        }
    }
}

/* ================= LOGIN LOGIC ================= */
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header("Location: " . $user['role'] . "/dashboard.php");
        exit();
    } else {
        $message = "Invalid email or password!";
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PMD College - Library Management System</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Arial, sans-serif; scroll-behavior: smooth; }
        body { background:#f4f6f9; color: #333; }

        /* Header */
        .header { background:#002147; padding:10px 40px; display:flex; justify-content:space-between; align-items:center; color:white; position: sticky; top: 0; z-index: 1000; }
        .logo-section { display:flex; align-items:center; }
        .logo-section img { height:50px; margin-right:15px; }
        .navbar a { color:white; text-decoration:none; margin-left:20px; font-weight: 500; }
        .navbar a:hover { color: #ffcc00; }

        /* Hero */
        .hero { background: #0056b3; color:white; text-align:center; padding:60px 20px; }
        
        /* Auth Card */
        .main { display:flex; justify-content:center; padding:40px 20px; }
        .card { background:white; width:420px; padding:30px; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        .tabs { display:flex; margin-bottom:20px; border-radius: 8px; overflow: hidden; border: 1px solid #ddd; }
        .tab-btn { flex:1; padding:12px; cursor:pointer; background:#f8f9fa; border:none; font-weight:bold; }
        .tab-btn.active { background:#002147; color:white; }
        input, select, button, textarea { width:100%; padding:12px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; font-size: 1rem; }
        button { background:#002147; color:white; border:none; cursor:pointer; font-weight:bold; transition: 0.3s; }
        button:hover { background:#004080; }
        
        .msg { text-align:center; margin-bottom:15px; padding:10px; border-radius:5px; font-size: 0.9rem; }
        .error { background: #f8d7da; color: #721c24; }
        .success { background: #d4edda; color: #155724; }
        .forgot-link { text-align: right; display: block; margin-top: -5px; margin-bottom: 15px; font-size: 0.85rem; color: #0056b3; text-decoration: none; }

        /* About Section */
        .section-container { padding: 60px 20px; max-width: 1100px; margin: 0 auto; }
        .white-bg { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .section-title { color: #002147; font-size: 2rem; margin-bottom: 20px; }
        .about-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .info-box { background: #f9f9f9; padding: 25px; border-left: 5px solid #0056b3; border-radius: 4px; }

        /* Support/Contact Us Section (Refined to match Image) */
        .support-wrapper { display: flex; gap: 40px; flex-wrap: wrap; align-items: flex-start; }
        .contact-details { flex: 1; min-width: 300px; }
        .contact-details h2 { color: #2d5a5a; margin-bottom: 20px; }
        .contact-item { margin-bottom: 20px; }
        .contact-item h4 { display: flex; align-items: center; gap: 10px; margin-bottom: 5px; color: #333; }
        .enquiry-card { flex: 1; min-width: 350px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .enquiry-card h3 { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: #002147; }
        .form-label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 0.9rem; }

        .footer { background:#002147; color:white; text-align:center; padding:20px; margin-top:40px; }
    </style>
</head>
<body>

<div class="header">
    <div class="logo-section">
        <img src="assets/images/logo.png" alt="PMD Logo">
        <h3>PMD College</h3>
    </div>
    <div class="navbar">
        <a href="#">Home</a>
        <a href="#about">About</a>
        <a href="#support">Support</a>
    </div>
</div>

<div class="hero">
    <h1>Library Management System</h1>
    <p>Empowering Knowledge • Inspiring Excellence</p>
</div>

<div class="main">
    <div class="card">
        <?php if ($message): ?>
            <div class="msg <?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="tabs">
            <button class="tab-btn active" id="btn-login" onclick="showTab('login')">Login</button>
            <button class="tab-btn" id="btn-register" onclick="showTab('register')">Register</button>
        </div>

        <form method="POST" id="loginForm">
            <input type="email" name="email" placeholder="College Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <a href="reset_password.php" class="forgot-link">Forgot Password?</a>
            <button type="submit" name="login">Sign In</button>
        </form>

        <form method="POST" id="registerForm" style="display:none;">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="College Email" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <select name="role">
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="register">Create Account</button>
        </form>
    </div>
</div>

<section id="about" class="section-container white-bg">
    <div style="text-align: center; margin-bottom: 40px;">
        <h2 class="section-title">Padmashri Manibhai Desai Mahavidyalaya</h2>
        <p>Co-educational College | Established 2002 | Uruli Kanchan, Pune</p>
    </div>
    <div class="about-grid">
        <div class="info-box">
            <h3>Academic Excellence</h3>
            <p>Affiliated with Savitribai Phule Pune University, providing quality education to rural youth.</p>
        </div>
        <div class="info-box">
            <h3>Facilities</h3>
            <p>Our 5-acre campus includes digital library access and well-equipped labs.</p>
        </div>
    </div>
</section>

<section id="support" class="section-container">
    <div class="support-wrapper">
        <div class="contact-details">
            <h2>Contact Us</h2>
            <p>Padmashri Manibhai Desai Mahavidyalaya was established to provide quality education with modern infrastructure.</p>
            
            <div class="contact-item">
                <h4>📍 Address</h4>
                <p>Uruli Kanchan,<br>Tal. Haveli, Dist. Pune – 412202</p>
            </div>

            <div class="contact-item">
                <h4>📞 Contact</h4>
                <p>For Enquiry:<br>+91 9172635673</p>
            </div>

            <div class="contact-item">
                <h4>✉️ Email ID</h4>
                <p>info@pmdcollege.in<br>admission@pmdcollege.in</p>
            </div>
        </div>

        <div class="enquiry-card">
            <h3>📝 Student Enquiry Form</h3>
            <form method="POST">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" placeholder="Enter your name" required>

                <label class="form-label">Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>

                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" placeholder="Enter mobile number">

                <label class="form-label">Message / Enquiry</label>
                <textarea name="message" rows="4" placeholder="Type your message..." required></textarea>

                <button type="submit" name="submit_enquiry" style="background:#002147; padding: 15px;">Submit Enquiry</button>
            </form>
        </div>
    </div>
</section>

<div class="footer">
    © <?= date("Y") ?> Padmashri Manibhai Desai College. All Rights Reserved.
</div>

<script>
function showTab(tab) {
    document.getElementById('loginForm').style.display = tab === 'login' ? 'block' : 'none';
    document.getElementById('registerForm').style.display = tab === 'register' ? 'block' : 'none';
    document.getElementById('btn-login').classList.toggle('active', tab === 'login');
    document.getElementById('btn-register').classList.toggle('active', tab === 'register');
}
</script>
</body>
</html>