<?php
// ============================================================
// login.php — User Authentication Page
// ============================================================
// Handles login form display and POST authentication.
// On success, stores user info in session and redirects to
// the dashboard (index.php).
// ============================================================

session_start();
require_once 'config/db.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $pdo  = getConnection();
        $stmt = $pdo->prepare('SELECT id, username, password, full_name FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        // Verify password against the stored bcrypt hash
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — ExpenseWise</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/trackers/assets/css/style.css">
</head>
<body class="login-page">

<div class="login-wrapper">
    <!-- Left decorative panel -->
    <div class="login-brand">
        <div class="brand-content">
            <div class="brand-icon">₱</div>
            <h1 class="brand-name">ExpenseWise</h1>
            <p class="brand-tagline">Track smarter.<br>Spend wiser.</p>
            <div class="brand-features">
                <div class="feat"><span>✦</span> Full CRUD Expense Management</div>
                <div class="feat"><span>✦</span> Category Breakdown & Summary</div>
                <div class="feat"><span>✦</span> Secure PostgreSQL Backend</div>
            </div>
        </div>
        <div class="brand-circles">
            <div class="circle c1"></div>
            <div class="circle c2"></div>
            <div class="circle c3"></div>
        </div>
    </div>

    <!-- Login form panel -->
    <div class="login-form-panel">
        <div class="login-card">
            <h2>Welcome back</h2>
            <p class="login-sub">Sign in to your ExpenseWise account</p>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <span>⚠</span> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Demo credentials hint -->
            <div class="demo-hint">
                <strong>Demo Account:</strong> username: <code>demo_user</code> &nbsp;|&nbsp; password: <code>password123</code>
            </div>

            <form method="POST" action="login.php" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-pw-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-pw" onclick="togglePw()" title="Show/hide password">👁</button>
                    </div>
                </div>

                <button type="submit" class="btn-primary btn-full">Sign In</button>
            </form>

            <p class="login-footer-note">
                This is a class project demo. All data is for educational purposes only.
            </p>
        </div>
    </div>
</div>

<script>
function togglePw() {
    const pw = document.getElementById('password');
    pw.type = pw.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
