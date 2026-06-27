<?php
// history.php — Purchase History Report with grand total at bottom
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/DBConn.php';

$user_id = intval($_SESSION['user_id']);

$orders = $conn->query(
    "SELECT order_id, session_id, order_date, order_total
     FROM tblOrder
     WHERE user_id = $user_id
     ORDER BY order_date DESC"
);

$history     = [];
$grand_total = 0;

if ($orders && $orders->num_rows > 0) {
    while ($order = $orders->fetch_assoc()) {
        $oid   = intval($order['order_id']);
        $lines = $conn->query(
            "SELECT ol.qty, ol.unit_price, ol.line_total,
                    c.item_name, c.brand, c.category
             FROM tblOrderLine ol
             LEFT JOIN tblClothes c ON ol.item_id = c.item_id
             WHERE ol.order_id = $oid"
        );
        $line_rows = [];
        if ($lines) {
            while ($line = $lines->fetch_assoc()) {
                $line_rows[] = $line;
            }
        }
        $history[]    = ['order' => $order, 'lines' => $line_rows];
        $grand_total += floatval($order['order_total']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase History — Pastimes</title>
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

    <h1>Purchase History</h1>
    <p style="color:#555;margin-bottom:24px;">
        All orders placed by <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>.
    </p>

    <?php if (empty($history)): ?>
        <p style="color:#888;">You have no purchase history yet.</p>
        <a href="shop.php" class="btn-browse">Start Shopping &rarr;</a>
    <?php else: ?>

        <?php foreach ($history as $h): ?>
            <?php $o = $h['order']; ?>
            <div style="background:#fff;border:1px solid #e5e5e5;border-radius:8px;margin-bottom:24px;overflow:hidden;">
                <div style="background:#f5f5f5;padding:14px 20px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <div>
                        <strong>Order #<?= str_pad($o['order_id'], 6, '0', STR_PAD_LEFT) ?></strong>
                        &nbsp;&nbsp;
                        <span style="color:#777;font-size:0.87rem;"><?= date('d M Y H:i', strtotime($o['order_date'])) ?></span>
                    </div>
                    <div style="font-size:0.8rem;color:#777;">
                        Session: <code><?= htmlspecialchars(substr($o['session_id'], 0, 20)) ?>...</code>
                    </div>
                </div>
                <table class="clothes-table" style="margin:0;border:none;">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($h['lines'] as $line): ?>
                    <tr>
                        <td><?= htmlspecialchars($line['item_name'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($line['brand'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($line['category'] ?? '—') ?></td>
                        <td><?= $line['qty'] ?></td>
                        <td>R <?= number_format($line['unit_price'], 2) ?></td>
                        <td><strong>R <?= number_format($line['line_total'], 2) ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align:right;font-weight:700;padding:12px;">Order Total:</td>
                            <td style="font-weight:700;padding:12px;">R <?= number_format($o['order_total'], 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endforeach; ?>

        <!-- GRAND TOTAL — total of ALL purchases at bottom of page -->
        <div style="background:#111;color:#fff;border-radius:8px;padding:20px 28px;margin-top:8px;display:flex;justify-content:space-between;align-items:center;">
            <span style="font-size:1.1rem;font-weight:600;letter-spacing:0.03em;">Total of All Purchases</span>
            <span style="font-size:1.4rem;font-weight:700;">R <?= number_format($grand_total, 2) ?></span>
        </div>

        <div style="margin-top:20px;">
            <a href="shop.php" class="btn-browse">&larr; Continue Shopping</a>
        </div>

    <?php endif; ?>

</div>

<footer class="site-footer">
    <span class="footer-logo">Pastimes.</span>
    <span>&copy; 2026 Pastimes.</span>
</footer>

</body>
</html>