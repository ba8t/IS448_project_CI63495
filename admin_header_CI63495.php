<?php
require_once 'admin_auth_CI63495.php';
require_once 'db_CI63495.php';

$adminPageTitle = isset($adminPageTitle) ? $adminPageTitle : 'Admin Panel';
$activeAdminNav = isset($activeAdminNav) ? $activeAdminNav : '';
$adminName = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($adminPageTitle); ?> - Retriever Grill Admin</title>
    <link rel="stylesheet" href="style_CI63495.css">
</head>
<body class="admin-body">

<div class="admin-topbar">
    <div>
        <strong>Admin Panel :</strong>
        <a href="home_CI63495.php" target="_blank">Public Site</a>
    </div>
    <div class="admin-topbar-right">
        <span>Welcome, <?php echo e($adminName); ?></span>
        <span><?php echo date('l, F j, Y'); ?></span>
        <a class="admin-logout-btn" href="admin_logout_CI63495.php">Logout</a>
    </div>
</div>

<div class="admin-nav-buttons">
    <a class="admin-nav-btn <?php echo ($activeAdminNav === 'categories') ? 'active' : ''; ?>"
       href="admin_categories_CI63495.php">Category</a>
    <a class="admin-nav-btn <?php echo ($activeAdminNav === 'products') ? 'active' : ''; ?>"
       href="admin_products_CI63495.php">Products</a>
    <a class="admin-nav-btn <?php echo ($activeAdminNav === 'styles') ? 'active' : ''; ?>"
       href="admin_styles_CI63495.php">Styles</a>
    <a class="admin-nav-btn <?php echo ($activeAdminNav === 'contacts') ? 'active' : ''; ?>"
       href="admin_contacts_CI63495.php">ContactUs</a>
</div>

<div class="admin-container">