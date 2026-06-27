<?php
// admin.php — Full Administrator Dashboard
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}
include 'includes/DBConn.php';

$msg = '';

// ---- VERIFY A USER ----
if (isset($_GET['verify'])) {
    $id = intval($_GET['verify']);
    $conn->query("UPDATE tblUser SET seller_status = 'verified' WHERE user_id = $id");
    header("Location: admin.php?msg=verified"); exit();
}

// ---- DELETE A USER ----
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM tblUser WHERE user_id = $id");
    header("Location: admin.php?msg=deleted"); exit();
}

// ---- ADD A NEW USER ----
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $fn   = $conn->real_escape_string(trim($_POST['full_name']));
    $em   = $conn->real_escape_string(trim($_POST['email']));
    $hash = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    $ph   = $conn->real_escape_string(trim($_POST['phone']));
    $ro   = $conn->real_escape_string($_POST['role']);
    $st   = ($ro === 'admin') ? 'verified' : 'pending';
    $conn->query(
        "INSERT INTO tblUser (full_name,email,password_hash,phone,role,seller_status)
         VALUES ('$fn','$em','$hash','$ph','$ro','$st')"
    );
    header("Location: admin.php?msg=added"); exit();
}

// ---- UPDATE AN EXISTING USER ----
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = intval($_POST['user_id']);
    $fn = $conn->real_escape_string(trim($_POST['full_name']));
    $em = $conn->real_escape_string(trim($_POST['email']));
    $ro = $conn->real_escape_string($_POST['role']);
    $st = $conn->real_escape_string($_POST['seller_status']);
    $conn->query(
        "UPDATE tblUser
         SET full_name='$fn', email='$em', role='$ro', seller_status='$st'
         WHERE user_id=$id"
    );
    header("Location: admin.php?msg=updated"); exit();
}

// ---- DELETE A CLOTHING ITEM ----
if (isset($_GET['del_item'])) {
    $iid = intval($_GET['del_item']);
    $conn->query("DELETE FROM tblClothes WHERE item_id = $iid");
    header("Location: admin.php?msg=item_deleted#clothes"); exit();
}

// ---- ADD A CLOTHING ITEM ----
if (isset($_POST['action']) && $_POST['action'] === 'add_item') {
    $nm  = $conn->real_escape_string(trim($_POST['item_name']));
    $br  = $conn->real_escape_string(trim($_POST['brand']));
    $cat = $conn->real_escape_string(trim($_POST['category']));
    $sz  = $conn->real_escape_string(trim($_POST['size']));
    $cd  = $conn->real_escape_string($_POST['condition_desc']);
    $pr  = floatval($_POST['price']);
    $ph  = $conn->real_escape_string(trim($_POST['photo_path']));
    $conn->query("INSERT INTO tblClothes (item_name,brand,category,size,condition_desc,price,photo_path,is_sold)
                  VALUES ('$nm','$br','$cat','$sz','$cd',$pr,'$ph',0)");
    header("Location: admin.php?msg=item_added#clothes"); exit();
}

// ---- EDIT A CLOTHING ITEM ----
if (isset($_POST['action']) && $_POST['action'] === 'edit_item') {
    $iid = intval($_POST['item_id']);
    $nm  = $conn->real_escape_string(trim($_POST['item_name']));
    $br  = $conn->real_escape_string(trim($_POST['brand']));
    $cat = $conn->real_escape_string(trim($_POST['category']));
    $sz  = $conn->real_escape_string(trim($_POST['size']));
    $cd  = $conn->real_escape_string($_POST['condition_desc']);
    $pr  = floatval($_POST['price']);
    $ph  = $conn->real_escape_string(trim($_POST['photo_path']));
    $conn->query("UPDATE tblClothes SET item_name='$nm',brand='$br',category='$cat',
                  size='$sz',condition_desc='$cd',price=$pr,photo_path='$ph'
                  WHERE item_id=$iid");
    header("Location: admin.php?msg=item_updated#clothes"); exit();
}

if (isset($_GET['msg'])) $msg = $_GET['msg'];

// Load stats
$total_users   = $conn->query("SELECT COUNT(*) AS c FROM tblUser")->fetch_assoc()['c'];
$pending_count = $conn->query("SELECT COUNT(*) AS c FROM tblUser WHERE seller_status='pending'")->fetch_assoc()['c'];
$all_users     = $conn->query("SELECT * FROM tblUser ORDER BY user_id DESC");
$pending_users = $conn->query("SELECT * FROM tblUser WHERE seller_status='pending'");
$all_clothes   = $conn->query("SELECT * FROM tblClothes ORDER BY listed_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Pastimes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="admin-wrap">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="sidebar-logo">
            Pastimes.
            <small>Admin Panel</small>
        </div>
        <nav class="sidebar-nav">
            <a href="admin.php" class="active">Dashboard</a>
            <a href="admin.php#pending">Pending Users</a>
            <a href="admin.php#users">All Users</a>
            <a href="admin.php#add">Add User</a>
            <a href="admin.php#clothes">Clothes Items</a>
            <a href="index.php">View Site</a>
        </nav>
        <div class="sidebar-logout">
            <a href="logout.php">Logout</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <h1>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h1>

        <?php if ($msg): ?>
            <div class="alert alert-success" style="margin-bottom:24px;">
                <?php
                $msgs = [
                    'verified'     => 'User verified successfully.',
                    'deleted'      => 'User deleted.',
                    'added'        => 'New user added.',
                    'updated'      => 'User updated.',
                    'item_deleted' => 'Clothing item deleted.',
                    'item_added'   => 'Clothing item added.',
                    'item_updated' => 'Clothing item updated.',
                ];
                echo $msgs[$msg] ?? htmlspecialchars($msg);
                ?>
            </div>
        <?php endif; ?>

        <!-- STATS ROW -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="sc-label">Total Users</div>
                <div class="sc-value"><?= $total_users ?></div>
            </div>
            <div class="stat-card">
                <div class="sc-label">Pending Approval</div>
                <div class="sc-value"><?= $pending_count ?></div>
            </div>
            <div class="stat-card">
                <div class="sc-label">Admin</div>
                <div class="sc-value" style="font-size:1rem;margin-top:6px;">
                    <?= htmlspecialchars($_SESSION['full_name']) ?>
                </div>
            </div>
        </div>

        <!-- PENDING VERIFICATIONS -->
        <div class="panel" id="pending">
            <h3>Pending User Verifications</h3>
            <?php if ($pending_users->num_rows === 0): ?>
                <p style="color:#bbb;font-size:0.87rem;">No pending verifications.</p>
            <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($u = $pending_users->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($u['full_name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>
                        <a href="admin.php?verify=<?= $u['user_id'] ?>"
                           class="act-btn act-verify">Verify</a>
                        <a href="admin.php?delete=<?= $u['user_id'] ?>"
                           class="act-btn act-delete"
                           onclick="return confirm('Delete <?= addslashes(htmlspecialchars($u['full_name'])) ?>?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- ALL USERS TABLE -->
        <div class="panel" id="users">
            <h3>All Users</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($u = $all_users->fetch_assoc()): ?>
                <tr>
                    <td><?= $u['user_id'] ?></td>
                    <td><?= htmlspecialchars($u['full_name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <span class="badge badge-<?= $u['role'] ?>">
                            <?= $u['role'] ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-<?= $u['seller_status'] === 'pending' ? 'pending' : 'verified' ?>">
                            <?= $u['seller_status'] ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($u['seller_status'] === 'pending'): ?>
                            <a href="admin.php?verify=<?= $u['user_id'] ?>"
                               class="act-btn act-verify">Verify</a>
                        <?php endif; ?>
                        <button class="act-btn act-edit"
                            onclick="openEdit(
                                <?= $u['user_id'] ?>,
                                '<?= addslashes($u['full_name']) ?>',
                                '<?= addslashes($u['email']) ?>',
                                '<?= $u['role'] ?>',
                                '<?= $u['seller_status'] ?>'
                            )">
                            Edit
                        </button>
                        <a href="admin.php?delete=<?= $u['user_id'] ?>"
                           class="act-btn act-delete"
                           onclick="return confirm('Delete this user?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- EDIT USER PANEL -->
        <div class="panel" id="editPanel" style="display:none;">
            <h3>Edit User</h3>
            <form method="POST" action="admin.php">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="user_id" id="editId">
                <div class="add-grid">
                    <div>
                        <label>Full Name</label>
                        <input type="text" name="full_name" id="editName" required>
                    </div>
                    <div>
                        <label>Email</label>
                        <input type="email" name="email" id="editEmail" required>
                    </div>
                    <div>
                        <label>Role</label>
                        <select name="role" id="editRole">
                            <option value="buyer">Buyer</option>
                            <option value="seller">Seller</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label>Status</label>
                        <select name="seller_status" id="editStatus">
                            <option value="pending">Pending</option>
                            <option value="verified">Verified</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="full">
                        <button type="submit" class="btn-add">Update User</button>
                        <button type="button" class="btn-cancel"
                                onclick="document.getElementById('editPanel').style.display='none'">
                            Cancel
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- ADD NEW USER FORM -->
        <div class="panel" id="add">
            <h3>Add New User</h3>
            <form method="POST" action="admin.php">
                <input type="hidden" name="action" value="add">
                <div class="add-grid">
                    <div>
                        <label>Full Name</label>
                        <input type="text" name="full_name" required placeholder="Full name">
                    </div>
                    <div>
                        <label>Email</label>
                        <input type="email" name="email" required placeholder="email@example.co.za">
                    </div>
                    <div>
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Password">
                    </div>
                    <div>
                        <label>Phone</label>
                        <input type="text" name="phone" placeholder="+27 XX XXX XXXX">
                    </div>
                    <div>
                        <label>Role</label>
                        <select name="role">
                            <option value="buyer">Buyer</option>
                            <option value="seller">Seller</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="full">
                        <button type="submit" class="btn-add">Add User</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- ══════════════════════════════════════
             CLOTHES MANAGEMENT — Add / Edit / Delete
             ══════════════════════════════════════ -->
        <div class="panel" id="clothes">
            <h3>Clothing Items — Add / Edit / Delete</h3>

            <!-- ADD ITEM FORM -->
            <details style="margin-bottom:20px;">
                <summary style="cursor:pointer;font-weight:600;padding:10px 0;">+ Add New Clothing Item</summary>
                <form method="POST" action="admin.php#clothes" style="margin-top:12px;">
                    <input type="hidden" name="action" value="add_item">
                    <div class="add-grid">
                        <div><label>Item Name</label><input type="text" name="item_name" required placeholder="e.g. Nike Hoodie"></div>
                        <div><label>Brand</label><input type="text" name="brand" required placeholder="e.g. Nike"></div>
                        <div><label>Category</label>
                            <select name="category">
                                <option value="tops">Tops</option>
                                <option value="jeans">Jeans</option>
                                <option value="dresses">Dresses</option>
                                <option value="shoes">Shoes</option>
                                <option value="bags">Bags</option>
                            </select>
                        </div>
                        <div><label>Size</label><input type="text" name="size" placeholder="e.g. M, 32, 9"></div>
                        <div><label>Condition</label>
                            <select name="condition_desc">
                                <option value="Good">Good</option>
                                <option value="Very Good">Very Good</option>
                                <option value="Like New">Like New</option>
                            </select>
                        </div>
                        <div><label>Price (R)</label><input type="number" name="price" step="0.01" min="0" required placeholder="e.g. 450.00"></div>
                        <div><label>Photo filename</label><input type="text" name="photo_path" placeholder="e.g. item1.jpg"></div>
                        <div class="full"><button type="submit" class="btn-add">Add Item</button></div>
                    </div>
                </form>
            </details>

            <!-- EDIT ITEM PANEL (hidden until Edit clicked) -->
            <div id="editItemPanel" style="display:none;background:#f9f9f9;border:1px solid #e5e5e5;border-radius:8px;padding:20px;margin-bottom:20px;">
                <h4 style="margin-top:0;">Edit Item</h4>
                <form method="POST" action="admin.php#clothes">
                    <input type="hidden" name="action" value="edit_item">
                    <input type="hidden" name="item_id" id="ei_id">
                    <div class="add-grid">
                        <div><label>Item Name</label><input type="text" name="item_name" id="ei_name" required></div>
                        <div><label>Brand</label><input type="text" name="brand" id="ei_brand" required></div>
                        <div><label>Category</label>
                            <select name="category" id="ei_cat">
                                <option value="tops">Tops</option>
                                <option value="jeans">Jeans</option>
                                <option value="dresses">Dresses</option>
                                <option value="shoes">Shoes</option>
                                <option value="bags">Bags</option>
                            </select>
                        </div>
                        <div><label>Size</label><input type="text" name="size" id="ei_size"></div>
                        <div><label>Condition</label>
                            <select name="condition_desc" id="ei_cond">
                                <option value="Good">Good</option>
                                <option value="Very Good">Very Good</option>
                                <option value="Like New">Like New</option>
                            </select>
                        </div>
                        <div><label>Price (R)</label><input type="number" name="price" id="ei_price" step="0.01" min="0" required></div>
                        <div><label>Photo filename</label><input type="text" name="photo_path" id="ei_photo"></div>
                        <div class="full">
                            <button type="submit" class="btn-add">Update Item</button>
                            <button type="button" class="btn-cancel"
                                    onclick="document.getElementById('editItemPanel').style.display='none'">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- CLOTHES TABLE -->
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($all_clothes && $all_clothes->num_rows > 0):
                    while ($ci = $all_clothes->fetch_assoc()): ?>
                <tr>
                    <td><?= $ci['item_id'] ?></td>
                    <td><?= htmlspecialchars($ci['item_name']) ?></td>
                    <td><?= htmlspecialchars($ci['brand']) ?></td>
                    <td><?= htmlspecialchars($ci['category']) ?></td>
                    <td><?= htmlspecialchars($ci['size']) ?></td>
                    <td>R <?= number_format($ci['price'], 2) ?></td>
                    <td>
                        <span class="badge badge-<?= $ci['is_sold'] ? 'pending' : 'verified' ?>">
                            <?= $ci['is_sold'] ? 'Sold' : 'Available' ?>
                        </span>
                    </td>
                    <td>
                        <button class="act-btn act-edit"
                            onclick="openItemEdit(
                                <?= $ci['item_id'] ?>,
                                '<?= addslashes(htmlspecialchars($ci['item_name'])) ?>',
                                '<?= addslashes(htmlspecialchars($ci['brand'])) ?>',
                                '<?= addslashes(htmlspecialchars($ci['category'])) ?>',
                                '<?= addslashes(htmlspecialchars($ci['size'])) ?>',
                                '<?= addslashes(htmlspecialchars($ci['condition_desc'])) ?>',
                                <?= $ci['price'] ?>,
                                '<?= addslashes(htmlspecialchars($ci['photo_path'])) ?>'
                            )">Edit</button>
                        <a href="admin.php?del_item=<?= $ci['item_id'] ?>"
                           class="act-btn act-delete"
                           onclick="return confirm('Delete this item?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="8" style="text-align:center;color:#aaa;padding:20px;">No items yet. Add one above.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

<script>
function openEdit(id, name, email, role, status) {
    document.getElementById('editId').value     = id;
    document.getElementById('editName').value   = name;
    document.getElementById('editEmail').value  = email;
    document.getElementById('editRole').value   = role;
    document.getElementById('editStatus').value = status;
    var panel = document.getElementById('editPanel');
    panel.style.display = 'block';
    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function openItemEdit(id, name, brand, cat, size, cond, price, photo) {
    document.getElementById('ei_id').value    = id;
    document.getElementById('ei_name').value  = name;
    document.getElementById('ei_brand').value = brand;
    document.getElementById('ei_cat').value   = cat;
    document.getElementById('ei_size').value  = size;
    document.getElementById('ei_cond').value  = cond;
    document.getElementById('ei_price').value = price;
    document.getElementById('ei_photo').value = photo;
    var panel = document.getElementById('editItemPanel');
    panel.style.display = 'block';
    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>

</body>
</html>