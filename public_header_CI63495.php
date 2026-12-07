<?php
require_once 'db_CI63495.php';

$theme = get_site_theme($conn);

// Fetch categories for the navigation dropdown
$navCategories = array();
$catSql = "SELECT category_id, category_name FROM Category_CI63495 ORDER BY category_name ASC";
$catRes = $conn->query($catSql);
if ($catRes) {
    while ($catRow = $catRes->fetch_assoc()) {
        $navCategories[] = $catRow;
    }
}

$pageTitle = isset($pageTitle) ? $pageTitle : 'Retriever Grill';
$searchValue = isset($_GET['q']) ? trim($_GET['q']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - Retriever Grill</title>
    <link rel="stylesheet" href="style_CI63495.css">
    <!-- Admin-controlled theme colors loaded from SiteTheme_CI63495 -->
    <style>
        body {
            background-color: <?php echo e($theme['body_color']); ?>;
        }
        header.site-header {
            background-color: <?php echo e($theme['header_color']); ?>;
        }
        footer.site-footer {
            background-color: <?php echo e($theme['footer_color']); ?>;
        }
        h1 {
            color: <?php echo e($theme['h1_color']); ?>;
        }
        h2 {
            color: <?php echo e($theme['h2_color']); ?>;
        }
        h3 {
            color: <?php echo e($theme['h3_color']); ?>;
        }
        p {
            color: <?php echo e($theme['p_color']); ?>;
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="brand-area">
            <span class="brand-badge">UMBC IS448</span>
            <h1 class="site-title">
                <a href="home_CI63495.php">Retriever Grill</a>
            </h1>
        </div>

        <form class="search-form" action="search_CI63495.php" method="GET">
            <input type="text" name="q" placeholder="Search menu..." value="<?php echo e($searchValue); ?>">
            <button type="submit">Search</button>
        </form>
    </div>
</header>

<nav class="main-nav">
    <div class="nav-inner">
        <span class="nav-brand">My Restaurant</span>
        <ul class="nav-links">
            <li><a href="home_CI63495.php">Home</a></li>

            <li class="dropdown" id="categoryDropdown">
                <button type="button" class="dropdown-toggle" id="categoryDropdownBtn">
                    Categories &#9662;
                </button>
                <ul class="dropdown-menu">
                    <li><a href="home_CI63495.php">All Categories</a></li>
                    <?php foreach ($navCategories as $navCat): ?>
                        <li>
                            <a href="home_CI63495.php?category_id=<?php echo (int)$navCat['category_id']; ?>">
                                <?php echo e($navCat['category_name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </li>

            <li><a href="contact_CI63495.php">Contact</a></li>
        </ul>
    </div>
</nav>

<main class="page-container">