<?php
// admin_login.php — Administrator login
// Password is verified against hashed password in tblUser
// Username must be an admin email address (role = 'admin')
session_start();
include 'includes/DBConn.php';

$error        = '';
$sticky_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $sticky_email = $email;

    // Only allow users where role = 'admin'
    $safe   = $conn->real_escape_string($email);
    $result = $conn->query(
        "SELECT * FROM tblUser WHERE email = '$safe' AND role = 'admin'"
    );
    $admin  = $result->fetch_assoc();

    // Verify hashed password
    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['user_id']   = $admin['user_id'];
        $_SESSION['full_name'] = $admin['full_name'];
        $_SESSION['role']      = 'admin';
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid administrator credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Pastimes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="site-nav fixed">
    <a href="index.php" class="nav-logo">Pastimes.</a>
    <ul class="nav-links"><li><a href="index.php">Back to site</a></li></ul>
    <div class="nav-icons"></div>
</nav>

<div class="form-page">
    <div class="form-card">

        <p class="form-logo">Pastimes.</p>
        <p class="form-tagline">Administrator access only</p>

        <?php if ($error): ?>
            <div class="sticky-note"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="admin_login.php">

            <div class="form-group">
                <label for="email">Admin Email Address</label>
                <input type="email"
                       id="email"
                       name="email"
                       placeholder="admin@pastimes.co.za"
                       value="<?= htmlspecialchars($sticky_email) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       required>
            </div>

            <button type="submit" class="btn-submit">Login as Administrator</button>

        </form>

        <div class="form-footer">
            <a href="login.php">Regular user login</a>
        </div>

    </div>
</div>

</body>
</html>