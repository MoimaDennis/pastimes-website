<?php
// register.php — New user registration
// - Creates password hash using password_hash()
// - New user is set to seller_status = 'pending' (admin must verify)
// - Sticky form: fields keep their values if there is an error
session_start();
include 'includes/DBConn.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $password  = trim($_POST['password']);
    $phone     = trim($_POST['phone']);
    $role      = ($_POST['role'] === 'seller') ? 'seller' : 'buyer';

    // Server-side required field check
    if (empty($full_name) || empty($email) || empty($password) || empty($phone)) {
        $error = "All fields are required.";
    } else {

        // Hash the password
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $safe_name  = $conn->real_escape_string($full_name);
        $safe_email = $conn->real_escape_string($email);
        $safe_phone = $conn->real_escape_string($phone);
        $safe_role  = $conn->real_escape_string($role);

        $sql = "INSERT INTO tblUser
                    (full_name, email, password_hash, phone, role, seller_status)
                VALUES
                    ('$safe_name','$safe_email','$hash','$safe_phone','$safe_role','pending')";

        if ($conn->query($sql)) {
            $success = "Registration successful! Your account is pending Administrator verification. You will be able to login once approved.";
        } else {
            $error = "That email address is already registered.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Pastimes</title>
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
        <a href="login.php"
           style="font-size:0.85rem;font-weight:600;color:#111;border-bottom:1px solid #111;">
            Sign in
        </a>
    </div>
</nav>

<div class="form-page">
    <div class="form-card">

        <p class="form-logo">Pastimes.</p>
        <p class="form-tagline">Create your account</p>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php elseif ($error): ?>
            <!-- Sticky note error -->
            <div class="sticky-note"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <!-- Sticky: value kept if form fails -->
                <input type="text"
                       id="full_name"
                       name="full_name"
                       placeholder="e.g. Valencia Mazibuko"
                       value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email"
                       id="email"
                       name="email"
                       placeholder="you@email.co.za"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Choose a strong password"
                       required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text"
                       id="phone"
                       name="phone"
                       placeholder="+27 XX XXX XXXX"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label>I am registering as a:</label>
                <div class="role-row">
                    <button type="button"
                            class="role-btn <?= (!isset($_POST['role']) || $_POST['role']==='buyer') ? 'selected' : '' ?>"
                            onclick="setRole('buyer', this)">
                        Buyer
                    </button>
                    <button type="button"
                            class="role-btn <?= (isset($_POST['role']) && $_POST['role']==='seller') ? 'selected' : '' ?>"
                            onclick="setRole('seller', this)">
                        Seller
                    </button>
                </div>
                <!-- Hidden input holds the selected role value -->
                <input type="hidden" id="roleVal" name="role"
                       value="<?= htmlspecialchars($_POST['role'] ?? 'buyer') ?>">
            </div>

            <div class="alert alert-info">
                New accounts are pending until verified by an Administrator.
            </div>

            <button type="submit" class="btn-submit">Create Account</button>

        </form>

        <div class="form-footer">
            Already have an account? <a href="login.php">Sign in</a>
        </div>

    </div>
</div>

<script>
function setRole(role, btn) {
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    document.getElementById('roleVal').value = role;
}
</script>

</body>
</html>