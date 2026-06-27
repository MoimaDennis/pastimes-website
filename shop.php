<?php
// shop.php — All clothing items in a table with AddToCart and ShowCart buttons
session_start();
include 'includes/DBConn.php';

$result = $conn->query("SELECT * FROM tblClothes WHERE is_sold = 0 ORDER BY listed_date DESC");
$items  = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

// Count items in cart for ShowCart badge
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse — Pastimes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="site-nav fixed">
    <a href="index.php" class="nav-logo">Pastimes.</a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="shop.php">Browse</a></li>
        <li><a href="shop.php?cat=tops">Tops</a></li>
        <li><a href="shop.php?cat=jeans">Jeans</a></li>
        <li><a href="shop.php?cat=dresses">Dresses</a></li>
        <li><a href="shop.php?cat=shoes">Shoes</a></li>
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

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:8px;">
        <div>
            <h1 style="margin:0;">All Clothing</h1>
            <p class="shop-sub" style="margin:4px 0 0;">Browse our full selection of pre-owned branded pieces.</p>
        </div>
        <!-- ShowCart button — shows shopping cart contents -->
        <a href="cart.php" class="btn-browse" style="background:#111;color:#fff;text-decoration:none;">
            &#128722; ShowCart
            <?php if ($cart_count > 0): ?>
                <span style="background:#e00;color:#fff;border-radius:50%;width:20px;height:20px;
                             display:inline-flex;align-items:center;justify-content:center;
                             font-size:0.75rem;margin-left:6px;">
                    <?= $cart_count ?>
                </span>
            <?php endif; ?>
        </a>
    </div>

    <!-- Category filter -->
    <?php
    $cat_filter = isset($_GET['cat']) ? strtolower(trim($_GET['cat'])) : 'all';
    $categories = ['all', 'tops', 'jeans', 'dresses', 'shoes', 'bags'];
    ?>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
        <?php foreach ($categories as $cat): ?>
            <a href="shop.php<?= $cat !== 'all' ? '?cat='.$cat : '' ?>"
               style="padding:6px 16px;border-radius:20px;border:1px solid #ccc;font-size:0.85rem;
                      text-decoration:none;color:#111;
                      <?= $cat_filter === $cat ? 'background:#111;color:#fff;border-color:#111;' : 'background:#fff;' ?>">
                <?= ucfirst($cat) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- TABLE — tblClothes data with AddToCart and ShowCart -->
    <table class="clothes-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Item Name</th>
                <th>Brand</th>
                <th>Category</th>
                <th>Size</th>
                <th>Condition</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

        <?php
        // Filter by category if set
        $filtered = [];
        foreach ($items as $row) {
            if ($cat_filter === 'all' || strtolower($row['category']) === $cat_filter) {
                $filtered[] = $row;
            }
        }

        if (!empty($filtered)):
            foreach ($filtered as $row):
        ?>
        <tr>
            <td>
                <img class="item-thumb"
                     src="images/<?= htmlspecialchars($row['photo_path']) ?>"
                     alt="<?= htmlspecialchars($row['item_name']) ?>"
                     onerror="this.style.opacity='0'">
            </td>
            <td><?= htmlspecialchars($row['item_name']) ?></td>
            <td><?= htmlspecialchars($row['brand']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td><?= htmlspecialchars($row['size']) ?></td>
            <td><?= htmlspecialchars($row['condition_desc']) ?></td>
            <td><strong>R <?= number_format($row['price'], 2) ?></strong></td>
            <td>
                <!-- AddToCart button — adds item to session cart -->
                <a href="cart.php?add=<?= $row['item_id'] ?>" class="table-cart-btn" style="text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                    <svg viewBox="0 0 24 24" style="width:16px;height:16px;">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                    AddToCart
                </a>
            </td>
        </tr>
        <?php
            endforeach;
        else:
            // Demo rows when DB is empty
            $demo = [
                [1,'item1.jpg','Nike Tech Hoodie',     'Nike',        'tops',    'M',  'Like New',  '850.00'],
                [2,'item2.jpg',"Levi's 501 Jeans",     "Levi's",      'jeans',   '32', 'Very Good', '490.00'],
                [3,'item3.jpg','Zara Floral Dress',     'Zara',        'dresses', 'S',  'Like New',  '320.00'],
                [4,'item4.jpg','Adidas Superstar',      'Adidas',      'shoes',   '9',  'Good',      '650.00'],
                [5,'item5.jpg','Guess Tote Bag',        'Guess',       'bags',    'OS', 'Good',      '890.00'],
            ];
            foreach ($demo as $d):
            if ($cat_filter !== 'all' && $cat_filter !== $d[4]) continue;
        ?>
        <tr>
            <td><img class="item-thumb" src="images/<?= $d[1] ?>" alt="<?= $d[2] ?>" onerror="this.style.opacity='0'"></td>
            <td><?= $d[2] ?></td>
            <td><?= $d[3] ?></td>
            <td><?= $d[4] ?></td>
            <td><?= $d[5] ?></td>
            <td><?= $d[6] ?></td>
            <td><strong>R <?= $d[7] ?></strong></td>
            <td>
                <a href="cart.php?add=<?= $d[0] ?>" class="table-cart-btn" style="text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                    <svg viewBox="0 0 24 24" style="width:16px;height:16px;">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                    AddToCart
                </a>
            </td>
        </tr>
        <?php
            endforeach;
        endif;
        ?>

        </tbody>
    </table>

    <div style="margin-top:20px;">
        <a href="cart.php" class="btn-browse" style="background:#111;color:#fff;">&#128722; ShowCart &rarr;</a>
    </div>

</div>

<footer class="site-footer">
    <span class="footer-logo">Pastimes.</span>
    <span>&copy; 2026 Pastimes.</span>
</footer>

</body>
</html>