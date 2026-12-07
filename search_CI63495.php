<?php
$pageTitle = 'Search Results';
require_once 'public_header_CI63495.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = array();

if ($query !== '') {
    $likeParam = '%' . $query . '%';
    $stmt = $conn->prepare(
        "SELECT p.product_id, p.name, p.description, p.price, p.image_path, c.category_name
         FROM Product_CI63495 p
         INNER JOIN Category_CI63495 c ON p.category_id = c.category_id
         WHERE p.name LIKE ? OR p.description LIKE ? OR c.category_name LIKE ?
         ORDER BY p.name ASC"
    );
    $stmt->bind_param("sss", $likeParam, $likeParam, $likeParam);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
    $stmt->close();
}
?>

<div class="intro-box">
    <h2>Search Results</h2>
    <?php if ($query === ''): ?>
        <p>Please enter a keyword in the search bar above to search our menu items.</p>
    <?php else: ?>
        <p>Showing results for <strong>"<?php echo e($query); ?>"</strong> (<?php echo count($results); ?> found).</p>
    <?php endif; ?>
</div>

<?php if ($query === ''): ?>
    <p><a class="btn btn-green" href="home_CI63495.php">Browse Full Menu</a></p>
<?php elseif (empty($results)): ?>
    <div class="alert alert-info">
        No menu items matched "<strong><?php echo e($query); ?></strong>". Try searching for another term like "burger", "fries", or "lemonade".
    </div>
    <p><a class="btn btn-green" href="home_CI63495.php">Back to Menu</a></p>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($results as $prod): ?>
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
                    <p><strong>Category:</strong> <?php echo e($prod['category_name']); ?></p>
                    <p><?php echo e($shortDesc); ?></p>
                    <p class="product-price">$<?php echo number_format((float)$prod['price'], 2); ?></p>
                    <div>
                        <a class="btn btn-green" href="product_details_CI63495.php?id=<?php echo (int)$prod['product_id']; ?>">
                            Details
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'public_footer_CI63495.php'; ?>