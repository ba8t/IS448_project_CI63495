<?php
$adminPageTitle = 'Manage Categories';
$activeAdminNav = 'categories';
require_once 'admin_header_CI63495.php';

$message = '';
$error = '';

// Handle Add, Edit, and Delete form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add') {
        $catName = isset($_POST['category_name']) ? trim($_POST['category_name']) : '';
        $catDesc = isset($_POST['description']) ? trim($_POST['description']) : '';

        if ($catName === '') {
            $error = 'Category name is required.';
        } else {
            $stmt = $conn->prepare("INSERT INTO Category_CI63495 (category_name, description) VALUES (?, ?)");
            $stmt->bind_param("ss", $catName, $catDesc);
            if ($stmt->execute()) {
                $message = 'Category added successfully.';
            } else {
                $error = 'Could not add category.';
            }
            $stmt->close();
        }
    } elseif ($action === 'edit') {
        $catId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
        $catName = isset($_POST['category_name']) ? trim($_POST['category_name']) : '';
        $catDesc = isset($_POST['description']) ? trim($_POST['description']) : '';

        if ($catId <= 0 || $catName === '') {
            $error = 'Valid category ID and name are required.';
        } else {
            $stmt = $conn->prepare("UPDATE Category_CI63495 SET category_name = ?, description = ? WHERE category_id = ?");
            $stmt->bind_param("ssi", $catName, $catDesc, $catId);
            if ($stmt->execute()) {
                $message = 'Category updated successfully.';
            } else {
                $error = 'Could not update category.';
            }
            $stmt->close();
        }
    } elseif ($action === 'delete') {
        $catId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
        if ($catId > 0) {
            $stmt = $conn->prepare("DELETE FROM Category_CI63495 WHERE category_id = ?");
            $stmt->bind_param("i", $catId);
            if ($stmt->execute()) {
                $message = 'Category (and its linked products) deleted.';
            } else {
                $error = 'Could not delete category.';
            }
            $stmt->close();
        }
    }
}

// Check if editing an existing category or opening the Add form
$editCat = null;
$showAddForm = isset($_GET['show_add']);

if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT category_id, category_name, description FROM Category_CI63495 WHERE category_id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editCat = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all categories
$categories = array();
$res = $conn->query("SELECT category_id, category_name, description FROM Category_CI63495 ORDER BY category_id DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>

<div class="admin-section-header">
    <h2>Manage Categories</h2>
    <div>
        <a class="btn btn-blue" href="admin_categories_CI63495.php?show_add=1">+ Add Category</a>
        <a class="btn btn-gray" href="admin_dashboard_CI63495.php">&larr; Back</a>
    </div>
</div>

<?php if ($message !== ''): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="alert alert-error"><?php echo e($error); ?></div>
<?php endif; ?>

<?php if ($showAddForm || $editCat): ?>
    <div class="card-box">
        <h3><?php echo $editCat ? 'Edit Category' : 'Add New Category'; ?></h3>
        <form action="admin_categories_CI63495.php" method="POST">
            <input type="hidden" name="action" value="<?php echo $editCat ? 'edit' : 'add'; ?>">
            <?php if ($editCat): ?>
                <input type="hidden" name="category_id" value="<?php echo (int)$editCat['category_id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="category_name">Category Name</label>
                <input type="text" id="category_name" name="category_name"
                       value="<?php echo $editCat ? e($editCat['category_name']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo $editCat ? e($editCat['description']) : ''; ?></textarea>
            </div>

            <button type="submit" class="btn btn-blue">
                <?php echo $editCat ? 'Save Changes' : 'Create Category'; ?>
            </button>
            <a class="btn btn-gray" href="admin_categories_CI63495.php">Cancel</a>
        </form>
    </div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($categories)): ?>
            <tr>
                <td colspan="4">No categories found. Click "+ Add Category" to create one.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo (int)$cat['category_id']; ?></td>
                    <td><?php echo e($cat['category_name']); ?></td>
                    <td><?php echo e($cat['description']); ?></td>
                    <td>
                        <a class="btn btn-yellow" href="admin_categories_CI63495.php?edit=<?php echo (int)$cat['category_id']; ?>">Edit</a>
                        <form class="inline-form" action="admin_categories_CI63495.php" method="POST"
                              onsubmit="return confirmDelete('category <?php echo e($cat['category_name']); ?> and any products inside it');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="category_id" value="<?php echo (int)$cat['category_id']; ?>">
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