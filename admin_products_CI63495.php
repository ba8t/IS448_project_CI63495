<?php
$adminPageTitle = 'Manage Products';
$activeAdminNav = 'products';
require_once 'admin_header_CI63495.php';

$message = '';
$error = '';
$uploadNotice = '';

// Helper to handle optional image upload while also supporting manual paths/URLs
function resolve_product_image($currentPath, &$uploadNotice) {
    $imagePath = trim($currentPath);

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        $uploadDir = __DIR__ . '/images';

        if (!in_array($ext, $allowed)) {
            $uploadNotice = 'Uploaded file was skipped (only JPG, PNG, GIF, or WEBP allowed).';
        } elseif (!is_dir($uploadDir) || !is_writable($uploadDir)) {
            $uploadNotice = 'Server folder "images/" is not writable; saved using the Image Path/URL field instead.';
        } else {
            $newFileName = 'prod_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
            $destination = $uploadDir . '/' . $newFileName;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $destination)) {
                $imagePath = 'images/' . $newFileName;
            }
        }
    }

    if ($imagePath === '') {
        $imagePath = 'images/placeholder_CI63495.svg';
    }

    return $imagePath;
}

// Handle Add, Edit, and Delete submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add') {
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $catId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
        $price = isset($_POST['price']) ? (float)$_POST['price'] : -1;
        $desc = isset($_POST['description']) ? trim($_POST['description']) : '';
        $imgPath = resolve_product_image(isset($_POST['image_path']) ? $_POST['image_path'] : '', $uploadNotice);

        if ($name === '' || $catId <= 0 || $price < 0 || $desc === '') {
            $error = 'Please fill in product name, category, valid price, and description.';
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO Product_CI63495 (category_id, name, description, price, image_path)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("issds", $catId, $name, $desc, $price, $imgPath);
            if ($stmt->execute()) {
                $message = 'Product added successfully.' . ($uploadNotice !== '' ? ' Note: ' . $uploadNotice : '');
            } else {
                $error = 'Could not add product.';
            }
            $stmt->close();
        }
    } elseif ($action === 'edit') {
        $prodId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $catId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
        $price = isset($_POST['price']) ? (float)$_POST['price'] : -1;
        $desc = isset($_POST['description']) ? trim($_POST['description']) : '';
        $imgPath = resolve_product_image(isset($_POST['image_path']) ? $_POST['image_path'] : '', $uploadNotice);

        if ($prodId <= 0 || $name === '' || $catId <= 0 || $price < 0 || $desc === '') {
            $error = 'Please fill in all required product fields.';
        } else {
            $stmt = $conn->prepare(
                "UPDATE Product_CI63495
                 SET category_id = ?, name = ?, description = ?, price = ?, image_path = ?
                 WHERE product_id = ?"
            );
            $stmt->bind_param("issdsi", $catId, $name, $desc, $price, $imgPath, $prodId);
            if ($stmt->execute()) {
                $message = 'Product updated successfully.' . ($uploadNotice !== '' ? ' Note: ' . $uploadNotice : '');
            } else {
                $error = 'Could not update product.';
            }
            $stmt->close();
        }
    } elseif ($action === 'delete') {
        $prodId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        if ($prodId > 0) {
            $stmt = $conn->prepare("DELETE FROM Product_CI63495 WHERE product_id = ?");
            $stmt->bind_param("i", $prodId);
            if ($stmt->execute()) {
                $message = 'Product deleted successfully.';
            } else {
                $error = 'Could not delete product.';
            }
            $stmt->close();
        }
    }
}

// Fetch categories for dropdown
$categories = array();
$catRes = $conn->query("SELECT category_id, category_name FROM Category_CI63495 ORDER BY category_name ASC");
if ($catRes) {
    while ($row = $catRes->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Check if editing or adding
$editProd = null;
$showAddForm = isset($_GET['show_add']);

if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM Product_CI63495 WHERE product_id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editProd = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all products with their category names
$products = array();
$prodRes = $conn->query(
    "SELECT p.product_id, p.name, p.description, p.price, p.image_path, c.category_name
     FROM Product_CI63495 p
     INNER JOIN Category_CI63495 c ON p.category_id = c.category_id
     ORDER BY p.product_id DESC"
);
if ($prodRes) {
    while ($row = $prodRes->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<div class="admin-section-header">
    <h2>Manage Products</h2>
    <div>
        <a class="btn btn-blue" href="admin_products_CI63495.php?show_add=1">+ Add Product</a>
        <a class="btn btn-gray" href="admin_dashboard_CI63495.php">&larr; Back</a>
    </div>
</div>

<?php if ($message !== ''): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="alert alert-error"><?php echo e($error); ?></div>
<?php endif; ?>

<?php if ($showAddForm || $editProd): ?>
    <div class="card-box">
        <h3><?php echo $editProd ? 'Edit Product' : 'Add New Product'; ?></h3>
        <form action="admin_products_CI63495.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $editProd ? 'edit' : 'add'; ?>">
            <?php if ($editProd): ?>
                <input type="hidden" name="product_id" value="<?php echo (int)$editProd['product_id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name"
                       value="<?php echo $editProd ? e($editProd['name']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo (int)$cat['category_id']; ?>"
                            <?php echo ($editProd && (int)$editProd['category_id'] === (int)$cat['category_id']) ? 'selected' : ''; ?>>
                            <?php echo e($cat['category_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" id="price" name="price" step="0.01" min="0"
                       value="<?php echo $editProd ? e($editProd['price']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" required><?php echo $editProd ? e($editProd['description']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="image_path">Image Path or URL (e.g., images/classic_burger.jpg)</label>
                <input type="text" id="image_path" name="image_path"
                       value="<?php echo $editProd ? e($editProd['image_path']) : 'images/placeholder_CI63495.svg'; ?>">
            </div>

            <div class="form-group">
                <label for="image_file">Or Upload Image File (optional)</label>
                <input type="file" id="image_file" name="image_file" accept="image/*">
            </div>

            <button type="submit" class="btn btn-blue">
                <?php echo $editProd ? 'Save Changes' : 'Create Product'; ?>
            </button>
            <a class="btn btn-gray" href="admin_products_CI63495.php">Cancel</a>
        </form>
    </div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="7">No products found. Click "+ Add Product" to add one.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $prod): ?>
                <?php
                $shortDesc = strlen($prod['description']) > 70
                    ? substr($prod['description'], 0, 67) . '...'
                    : $prod['description'];
                $imgPath = !empty($prod['image_path']) ? $prod['image_path'] : 'images/placeholder_CI63495.svg';
                ?>
                <tr>
                    <td><?php echo (int)$prod['product_id']; ?></td>
                    <td>
                        <img class="admin-thumb" src="<?php echo e($imgPath); ?>"
                             alt="<?php echo e($prod['name']); ?>"
                             onerror="this.onerror=null; this.src='images/placeholder_CI63495.svg';">
                    </td>
                    <td><?php echo e($prod['name']); ?></td>
                    <td><?php echo e($prod['category_name']); ?></td>
                    <td>$<?php echo number_format((float)$prod['price'], 2); ?></td>
                    <td><?php echo e($shortDesc); ?></td>
                    <td>
                        <a class="btn btn-yellow" href="admin_products_CI63495.php?edit=<?php echo (int)$prod['product_id']; ?>">Edit</a>
                        <form class="inline-form" action="admin_products_CI63495.php" method="POST"
                              onsubmit="return confirmDelete('product <?php echo e($prod['name']); ?>');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="product_id" value="<?php echo (int)$prod['product_id']; ?>">
                            <button type="submit" class="btn btn-red">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

</div>
<script src="script_CI63495.js"></script>
</body>
</html>