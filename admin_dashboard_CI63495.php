<?php
$adminPageTitle = 'Dashboard';
$activeAdminNav = '';
require_once 'admin_header_CI63495.php';

// Quick overview counts
$catCount = 0;
$prodCount = 0;
$msgCount = 0;

if ($res = $conn->query("SELECT COUNT(*) AS cnt FROM Category_CI63495")) {
    $catCount = (int)$res->fetch_assoc()['cnt'];
}
if ($res = $conn->query("SELECT COUNT(*) AS cnt FROM Product_CI63495")) {
    $prodCount = (int)$res->fetch_assoc()['cnt'];
}
if ($res = $conn->query("SELECT COUNT(*) AS cnt FROM Contact_CI63495")) {
    $msgCount = (int)$res->fetch_assoc()['cnt'];
}
?>

<div class="card-box">
    <h2>Admin Dashboard</h2>
    <p>Select a section above to manage menu categories, update products, customize public website colors, or read customer messages.</p>

    <div class="stats-grid">
        <div class="stat-card">
            <div>Total Categories</div>
            <div class="stat-number"><?php echo $catCount; ?></div>
            <a href="admin_categories_CI63495.php">Manage Categories &rarr;</a>
        </div>

        <div class="stat-card">
            <div>Total Products</div>
            <div class="stat-number"><?php echo $prodCount; ?></div>
            <a href="admin_products_CI63495.php">Manage Products &rarr;</a>
        </div>

        <div class="stat-card">
            <div>Contact Messages</div>
            <div class="stat-number"><?php echo $msgCount; ?></div>
            <a href="admin_contacts_CI63495.php">View Messages &rarr;</a>
        </div>
    </div>
</div>

</div>
<script src="script_CI63495.js"></script>
</body>
</html>