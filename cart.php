<?php
// cart.php — Shopping Cart
session_start();
include 'includes/DBConn.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$msg = '';

// ADD TO CART
if (isset($_GET['add'])) {
    $item_id = intval($_GET['add']);
    $result  = $conn->query("SELECT * FROM tblClothes WHERE item_id = $item_id AND is_sold = 0");
    $item    = $result ? $result->fetch_assoc() : null;

    if ($item) {
        if (isset($_SESSION['cart'][$item_id])) {
            // Same item already in cart — increase quantity, no new item added
            $_SESSION['cart'][$item_id]['qty']++;
            $msg = 'qty_increased';
        } else {
            $_SESSION['cart'][$item_id] = [
                'item_id'    => $item['item_id'],
                'item_name'  => $item['item_name'],
                'brand'      => $item['brand'],
                'price'      => $item['price'],
                'photo_path' => $item['photo_path'],
                'qty'        => 1,
            ];
            $msg = 'added';
        }
    }
    header("Location: cart.php?msg=$msg");
    exit();
}

// REMOVE FROM CART
if (isset($_GET['remove'])) {
    $item_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$item_id]);
    header("Location: cart.php");
    exit();
}

// UPDATE QUANTITY
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $id  = intval($id);
        $qty = intval($qty);
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } elseif (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }
    header("Location: cart.php");
    exit();
}

// CLEAR CART
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
}

$cart  = $_SESSION['cart'];
$total = 0;
foreach ($cart as $c) {
    $total += $c['price'] * $c['qty'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart — Pastimes</title>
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
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php" style="font-size:0.85rem;font-weight:600;color:#111;border-bottom:1px solid #111;">Logout</a>
        <?php else: ?>
            <a href="login.php" style="font-size:0.85rem;font-weight:600;color:#111;border-bottom:1px solid #111;">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="shop-page">

    <h1>Shopping Cart</h1>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'added'): ?>
        <div class="alert alert-success">Item added to cart.</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'qty_increased'): ?>
        <div class="alert alert-success">You already have this item — quantity increased.</div>
    <?php endif; ?>

    <?php if (empty($cart)): ?>
        <p style="color:#888;font-size:1rem;margin:40px 0;">Your cart is empty.</p>
        <a href="shop.php" class="btn-browse">Continue Shopping &rarr;</a>

    <?php else: ?>

    <form method="POST" action="cart.php">
    <input type="hidden" name="update_qty" value="1">
    <table class="clothes-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Item</th>
                <th>Brand</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Remove</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cart as $id => $c): ?>
        <tr>
            <td>
                <img class="item-thumb"
                     src="images/<?= htmlspecialchars($c['photo_path']) ?>"
                     alt="<?= htmlspecialchars($c['item_name']) ?>"
                     onerror="this.style.opacity='0'">
            </td>
            <td><?= htmlspecialchars($c['item_name']) ?></td>
            <td><?= htmlspecialchars($c['brand']) ?></td>
            <td>R <?= number_format($c['price'], 2) ?></td>
            <td>
                <input type="number" name="qty[<?= $id ?>]"
                       value="<?= $c['qty'] ?>" min="1" max="10"
                       style="width:60px;padding:4px 6px;border:1px solid #ccc;border-radius:4px;">
            </td>
            <td><strong>R <?= number_format($c['price'] * $c['qty'], 2) ?></strong></td>
            <td>
                <a href="cart.php?remove=<?= $id ?>"
                   style="color:#c00;font-weight:600;text-decoration:none;"
                   onclick="return confirm('Remove this item?')">&#10005; Remove</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right;font-weight:700;padding:16px 12px;">Cart Total:</td>
                <td style="font-weight:700;font-size:1.1rem;color:#111;padding:16px 12px;">
                    R <?= number_format($total, 2) ?>
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;">
        <button type="submit" class="btn-browse" style="background:#333;color:#fff;border:none;cursor:pointer;">
            &#8635; Update Cart
        </button>
    </div>
    </form>

    <div style="display:flex;gap:12px;margin-top:14px;flex-wrap:wrap;align-items:center;">
        <!-- CONTINUE SHOPPING — cart stays intact -->
        <a href="shop.php" class="btn-browse">&larr; Continue Shopping</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="checkout.php" class="btn-browse" style="background:#111;color:#fff;">Checkout &rarr;</a>
        <?php else: ?>
            <!-- Not logged in: send to login/register page -->
            <a href="login.php?from=checkout" class="btn-browse" style="background:#111;color:#fff;">Login to Checkout &rarr;</a>
        <?php endif; ?>

        <a href="cart.php?clear=1" style="color:#c00;font-size:0.85rem;margin-left:auto;"
           onclick="return confirm('Clear entire cart?')">Clear Cart</a>
    </div>

    <?php endif; ?>

</div>

<footer class="site-footer">
    <span class="footer-logo">Pastimes.</span>
    <span>&copy; 2026 Pastimes.</span>
</footer>

</body>
</html>