<?php
$pageTitle = 'Home';
require_once 'public_header_CI63495.php';

$selectedCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

// Fetch either the selected category or all categories
$categories = array();
if ($selectedCategoryId > 0) {
    $stmt = $conn->prepare("SELECT category_id, category_name, description FROM Category_CI63495 WHERE category_id = ?");
    $stmt->bind_param("i", $selectedCategoryId);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $categories[] = $row;
    }
    $stmt->close();
} else {
    $res = $conn->query("SELECT category_id, category_name, description FROM Category_CI63495 ORDER BY category_id ASC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $categories[] = $row;
        }
    }
}
?>

<div class="intro-box">
    <h2>Welcome to Retriever Grill</h2>
    <p>Browse our freshly made burgers, crispy sides, cold drinks, and desserts. Use the Categories dropdown or search bar above to find your favorites.</p>
</div>

<?php if ($selectedCategoryId > 0): ?>
    <p><a href="home_CI63495.php">&larr; Show All Categories</a></p>
<?php endif; ?>

<?php if (empty($categories)): ?>
    <div class="alert alert-info">
        No categories were found. Please check back soon or <a href="home_CI63495.php">view all menu items</a>.
    </div>
<?php else: ?>
    <?php foreach ($categories as $cat): ?>
        <?php
        $prodStmt = $conn->prepare(
            "SELECT product_id, name, description, price, image_path
             FROM Product_CI63495
             WHERE category_id = ?
             ORDER BY product_id ASC"
        );
        $prodStmt->bind_param("i", $cat['category_id']);
        $prodStmt->execute();
        $prodRes = $prodStmt->get_result();
        ?>
        <section class="category-section">
            <h2 class="category-heading"><?php echo e($cat['category_name']); ?></h2>
            <?php if (!empty($cat['description'])): ?>
                <p class="category-desc"><?php echo e($cat['description']); ?></p>
            <?php endif; ?>

            <?php if ($prodRes->num_rows === 0): ?>
                <p>No menu items currently listed in this category.</p>
            <?php else: ?>
                <div class="product-grid">
                    <?php while ($prod = $prodRes->fetch_assoc()): ?>
                        <?php
                        $shortDesc = $prod['description'];
                        if (strlen($shortDesc) > 105) {
                            $shortDesc = substr($shortDesc, 0, 102) . '...';
                        }
                        $imgPath = !empty($prod['image_path']) ? $prod['image_path'] : 'images/placeholder_CI63495.svg';
                        ?>
                        <article class="product-card">
                            <img src="<?php echo e($imgPath); ?>"
                                 alt="<?php echo e($prod['name']); ?>"
                                 onerror="this.onerror=null; this.src='images/placeholder_CI63495.svg';">
                            <div class="product-card-body">
                                <h3><?php echo e($prod['name']); ?></h3>
                                <p><?php echo e($shortDesc); ?></p>
                                <p class="product-price">$<?php echo number_format((float)$prod['price'], 2); ?></p>
                                <div>
                                    <a class="btn btn-green" href="product_details_CI63495.php?id=<?php echo (int)$prod['product_id']; ?>">
                                        Details
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>
        <?php $prodStmt->close(); ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once 'public_footer_CI63495.php'; ?>