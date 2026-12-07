<?php
$adminPageTitle = 'Contact Messages';
$activeAdminNav = 'contacts';
require_once 'admin_header_CI63495.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delId = (int)$_POST['delete_id'];
    if ($delId > 0) {
        $stmt = $conn->prepare("DELETE FROM Contact_CI63495 WHERE contact_id = ?");
        $stmt->bind_param("i", $delId);
        if ($stmt->execute()) {
            $message = 'Message deleted.';
        }
        $stmt->close();
    }
}

$contacts = array();
$res = $conn->query("SELECT contact_id, name, email, message, submitted_at FROM Contact_CI63495 ORDER BY submitted_at DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $contacts[] = $row;
    }
}
?>

<div class="admin-section-header">
    <h2>Customer Contact Submissions</h2>
    <a class="btn btn-gray" href="admin_dashboard_CI63495.php">&larr; Back</a>
</div>

<?php if ($message !== ''): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Submitted At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($contacts)): ?>
            <tr>
                <td colspan="6">No contact messages submitted yet.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($contacts as $c): ?>
                <tr>
                    <td><?php echo (int)$c['contact_id']; ?></td>
                    <td><?php echo e($c['name']); ?></td>
                    <td><?php echo e($c['email']); ?></td>
                    <td><?php echo nl2br(e($c['message'])); ?></td>
                    <td><?php echo e($c['submitted_at']); ?></td>
                    <td>
                        <form class="inline-form" action="admin_contacts_CI63495.php" method="POST"
                              onsubmit="return confirmDelete('this contact message');">
                            <input type="hidden" name="delete_id" value="<?php echo (int)$c['contact_id']; ?>">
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