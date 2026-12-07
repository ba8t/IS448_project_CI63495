<?php
$pageTitle = 'Product Details';
require_once 'public_header_CI63495.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

if ($productId > 0) {
    $stmt = $conn->prepare(
        "SELECT p.product_id, p.name, p.description, p.price, p.image_path,
                c.category_id, c.category_name
         FROM Product_CI63495 p
         INNER JOIN Category_CI63495 c ON p.category_id = c.category_id
         WHERE p.product_id = ?"
    );
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $res = $stmt->get_result();
    $product = $res->fetch_assoc();
    $stmt->close();
}
?>

<?php if (!$product): ?>
    <div class="card-box">
        <h2>Item Not Found</h2>
        <p>Sorry, we could not find the menu item you requested.</p>
        <a class="btn btn-green" href="home_CI63495.php">Back to Menu</a>
    </div>
<?php else: ?>
    <?php
    $imgPath = !empty($product['image_path']) ? $product['image_path'] : 'images/placeholder_CI63495.svg';
    ?>
    <p>
        <a href="home_CI63495.php">&larr; Back to Full Menu</a> |
        <a href="home_CI63495.php?category_id=<?php echo (int)$product['category_id']; ?>">
            More in <?php echo e($product['category_name']); ?>
        </a>
    </p>

    <div class="details-layout">
        <div class="details-image-col">
            <img src="<?php echo e($imgPath); ?>"
                 alt="<?php echo e($product['name']); ?>"
                 onerror="this.onerror=null; this.src='images/placeholder_CI63495.svg';">
        </div>

        <div class="details-info-col">
            <h2><?php echo e($product['name']); ?></h2>
            <p><strong>Category:</strong> <?php echo e($product['category_name']); ?></p>
            <p class="details-price">$<?php echo number_format((float)$product['price'], 2); ?></p>
            <p>Prepared fresh to order at Retriever Grill. Have questions about ingredients or allergens?</p>
            <a class="btn btn-green" href="contact_CI63495.php">Ask Us a Question</a>
        </div>
    </div>

    <div class="details-desc-box">
        <h3>Description</h3>
        <p><?php echo nl2br(e($product['description'])); ?></p>
    </div>
<?php endif; ?>

<?php require_once 'public_footer_CI63495.php'; ?>