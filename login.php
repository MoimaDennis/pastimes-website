<?php
// login.php — User login
session_start();
include 'includes/DBConn.php';

$error        = '';
$sticky_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $sticky_email = $email;

    $safe   = $conn->real_escape_string($email);
    $result = $conn->query("SELECT * FROM tblUser WHERE email = '$safe'");
    $user   = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email']     = $user['email'];
        $_SESSION['role']      = $user['role'];

        // If came from checkout, go back to checkout after login
        if (isset($_GET['from']) && $_GET['from'] === 'checkout') {
            header("Location: checkout.php");
        } elseif ($user['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: user.php");
        }
        exit();

    } else {
        $error = "Incorrect email or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Pastimes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="site-nav fixed">
    <a href="index.php" class="nav-logo">Pastimes.</a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="shop.php">Browse</a></li>
    </ul>
    <div class="nav-icons">
        <a href="register.php"
           style="font-size:0.85rem;font-weight:600;color:#111;border-bottom:1px solid #111;">
            Create account
        </a>
    </div>
</nav>

<div class="form-page">
    <div class="form-card">

        <p class="form-logo">Pastimes.</p>
        <p class="form-tagline">Sign in to your account</p>

        <?php if (isset($_GET['from']) && $_GET['from'] === 'checkout'): ?>
            <div class="alert alert-success" style="margin-bottom:16px;background:#fff8e1;border:1px solid #f5c518;color:#7a5f00;padding:12px 16px;border-radius:6px;">
                Please login or <a href="register.php">register</a> to complete your checkout.
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="sticky-note">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php<?= isset($_GET['from']) ? '?from='.htmlspecialchars($_GET['from']) : '' ?>">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email"
                       id="email"
                       name="email"
                       placeholder="you@email.co.za"
                       value="<?= htmlspecialchars($sticky_email) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Your password"
                       required>
            </div>

            <button type="submit" class="btn-submit">Login</button>

        </form>

        <div class="form-footer">
            Don't have an account?
            <a href="register.php">Register here</a>
            <br><br>
            <a href="admin_login.php">Administrator login</a>
        </div>

    </div>
</div>

</body>
</html>