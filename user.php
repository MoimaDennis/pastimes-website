<?php
// user.php — Shown after a user logs in successfully
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account — Pastimes</title>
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
        <a href="logout.php"
           style="font-size:0.85rem;font-weight:600;color:#111;border-bottom:1px solid #111;">
            Logout
        </a>
    </div>
</nav>

<!-- User welcome banner -->
<div class="user-welcome">
    <p class="uw-eyebrow">Logged In</p>
    <h1>User <?= htmlspecialchars($_SESSION['full_name']) ?> is logged in</h1>
</div>

<div class="user-body">
    <p>Welcome to Pastimes. Your account type is:
        <strong><?= ucfirst($_SESSION['role']) ?></strong>
    </p>

    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;">
        <a href="shop.php" class="btn-browse">Browse the Shop &rarr;</a>
        <a href="cart.php" class="btn-browse" style="background:#333;color:#fff;">View Cart &rarr;</a>
        <a href="history.php" class="btn-browse" style="background:#111;color:#fff;">Purchase History &rarr;</a>
    </div>
</div>

<footer class="site-footer">
    <span class="footer-logo">Pastimes.</span>
    <span>&copy; 2026 Pastimes.</span>
</footer>

</body>
</html>