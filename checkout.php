<?php
// checkout.php — Processes cart, writes to tblOrderLine, empties cart
session_start();
include 'includes/DBConn.php';

// Must be logged in — redirects to login/register if not
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?from=checkout");
    exit();
}

// Cart must not be empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$user_id    = intval($_SESSION['user_id']);
$session_id = session_id();
$cart       = $_SESSION['cart'];
$order_total = 0;
$order_lines = [];
$checkout_done = false;
$order_id = 0;

foreach ($cart as $c) {
    $order_total += $c['price'] * $c['qty'];
    $order_lines[] = $c;
}

// PROCESS CHECKOUT on form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_checkout'])) {

    // 1. Insert parent order record
    $conn->query(
        "INSERT INTO tblOrder (user_id, session_id, order_total, order_date)
         VALUES ($user_id, '$session_id', 0, NOW())"
    );
    $order_id = $conn->insert_id;

    $total = 0;
    $order_lines = [];

    // 2. Write each item to tblOrderLine and mark sold in tblClothes
    foreach ($cart as $item_id => $c) {
        $item_id  = intval($item_id);
        $qty      = intval($c['qty']);
        $price    = floatval($c['price']);
        $subtotal = $price * $qty;
        $total   += $subtotal;

        // Write line to tblOrderLine
        $conn->query(
            "INSERT INTO tblOrderLine (order_id, item_id, qty, unit_price, line_total)
             VALUES ($order_id, $item_id, $qty, $price, $subtotal)"
        );

        // Decrement quantity — mark item as sold in tblClothes
        $conn->query("UPDATE tblClothes SET is_sold = 1 WHERE item_id = $item_id");

        $order_lines[] = [
            'name'     => $c['item_name'],
            'qty'      => $qty,
            'price'    => $price,
            'subtotal' => $subtotal,
        ];
    }

    // 3. Update the order total
    $conn->query("UPDATE tblOrder SET order_total = $total WHERE order_id = $order_id");
    $order_total = $total;

    // 4. EMPTY the shopping cart array after checkout
    $_SESSION['cart'] = [];

    $checkout_done = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — Pastimes</title>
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
        <a href="logout.php" style="font-size:0.85rem;font-weight:600;color:#111;border-bottom:1px solid #111;">Logout</a>
    </div>
</nav>

<div class="shop-page">

<?php if ($checkout_done): ?>

    <div style="text-align:center;padding:60px 20px;">
        <div style="font-size:3rem;">&#10003;</div>
        <h1 style="margin:16px 0 8px;">Order Confirmed!</h1>
        <p style="color:#555;margin-bottom:24px;">
            Thank you, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>! Your order has been placed.
        </p>

        <div style="background:#f5f5f5;border-radius:8px;padding:20px 32px;display:inline-block;text-align:left;margin-bottom:28px;">
            <p style="margin:4px 0;">
                <strong>Order Number (orderNum):</strong>
                <span style="font-family:monospace;background:#fff;padding:2px 8px;border-radius:3px;">
                    #<?= str_pad($order_id, 6, '0', STR_PAD_LEFT) ?>
                </span>
            </p>
            <p style="margin:4px 0;">
                <strong>Session ID (sessionId):</strong>
                <span style="font-family:monospace;background:#fff;padding:2px 8px;border-radius:3px;font-size:0.78rem;">
                    <?= htmlspecialchars($session_id) ?>
                </span>
            </p>
            <p style="margin:12px 0 4px;"><strong>Items Ordered:</strong></p>
            <?php foreach ($order_lines as $line): ?>
                <p style="margin:2px 0 2px 12px;font-size:0.9rem;">
                    &bull; <?= htmlspecialchars($line['name']) ?>
                    &times; <?= $line['qty'] ?> &mdash; R <?= number_format($line['subtotal'], 2) ?>
                </p>
            <?php endforeach; ?>
            <p style="margin:12px 0 0;border-top:1px solid #ddd;padding-top:10px;">
                <strong>Total Paid: R <?= number_format($order_total, 2) ?></strong>
            </p>
        </div>

        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="shop.php" class="btn-browse">&larr; Continue Shopping</a>
            <a href="history.php" class="btn-browse" style="background:#111;color:#fff;">View Purchase History &rarr;</a>
        </div>
    </div>

<?php else: ?>

    <h1>Checkout</h1>
    <p style="color:#555;margin-bottom:24px;">
        Logged in as <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>. Review your order below.
    </p>

    <table class="clothes-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Brand</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cart as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['item_name']) ?></td>
            <td><?= htmlspecialchars($c['brand']) ?></td>
            <td>R <?= number_format($c['price'], 2) ?></td>
            <td><?= $c['qty'] ?></td>
            <td><strong>R <?= number_format($c['price'] * $c['qty'], 2) ?></strong></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right;font-weight:700;padding:14px 12px;">Order Total:</td>
                <td style="font-weight:700;font-size:1.1rem;padding:14px 12px;">
                    R <?= number_format($order_total, 2) ?>
                </td>
            </tr>
        </tfoot>
    </table>

    <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;">
        <a href="cart.php" class="btn-browse">&larr; Back to Cart</a>
        <form method="POST" action="checkout.php" style="display:inline;">
            <input type="hidden" name="confirm_checkout" value="1">
            <button type="submit" class="btn-browse" style="background:#111;color:#fff;border:none;cursor:pointer;">
                Confirm &amp; Pay &rarr;
            </button>
        </form>
    </div>

<?php endif; ?>

</div>

<footer class="site-footer">
    <span class="footer-logo">Pastimes.</span>
    <span>&copy; 2026 Pastimes.</span>
</footer>

</body>
</html>