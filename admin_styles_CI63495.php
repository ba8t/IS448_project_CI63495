<?php
$adminPageTitle = 'Manage Site Colors';
$activeAdminNav = 'styles';
require_once 'admin_header_CI63495.php';

$message = '';
$error = '';

function valid_hex_color($val, $fallback) {
    return preg_match('/^#[0-9A-Fa-f]{6}$/', $val) ? $val : $fallback;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset_defaults'])) {
        $h1 = '#0a6814';
        $h2 = '#0a6814';
        $h3 = '#222222';
        $p  = '#444444';
        $header = '#ffffff';
        $body   = '#f5f5f5';
        $footer = '#0a6814';
    } else {
        $h1     = valid_hex_color(isset($_POST['h1_color']) ? $_POST['h1_color'] : '', '#0a6814');
        $h2     = valid_hex_color(isset($_POST['h2_color']) ? $_POST['h2_color'] : '', '#0a6814');
        $h3     = valid_hex_color(isset($_POST['h3_color']) ? $_POST['h3_color'] : '', '#222222');
        $p      = valid_hex_color(isset($_POST['p_color']) ? $_POST['p_color'] : '', '#444444');
        $header = valid_hex_color(isset($_POST['header_color']) ? $_POST['header_color'] : '', '#ffffff');
        $body   = valid_hex_color(isset($_POST['body_color']) ? $_POST['body_color'] : '', '#f5f5f5');
        $footer = valid_hex_color(isset($_POST['footer_color']) ? $_POST['footer_color'] : '', '#0a6814');
    }

    $stmt = $conn->prepare(
        "UPDATE SiteTheme_CI63495
         SET h1_color = ?, h2_color = ?, h3_color = ?, p_color = ?,
             header_color = ?, body_color = ?, footer_color = ?
         WHERE theme_id = 1"
    );
    $stmt->bind_param("sssssss", $h1, $h2, $h3, $p, $header, $body, $footer);

    if ($stmt->execute()) {
        $message = isset($_POST['reset_defaults'])
            ? 'Site colors were reset to default values.'
            : 'Site colors updated! Refresh the public site to see your changes.';
    } else {
        $error = 'Failed to save theme colors.';
    }
    $stmt->close();
}

$theme = get_site_theme($conn);
?>

<div class="admin-section-header">
    <h2>Customize Public Website Colors</h2>
    <a class="btn btn-gray" href="admin_dashboard_CI63495.php">&larr; Back</a>
</div>

<?php if ($message !== ''): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="alert alert-error"><?php echo e($error); ?></div>
<?php endif; ?>

<div class="card-box">
    <p>Choose colors for headings, paragraphs, and page sections. All changes apply immediately across every public page.</p>

    <form action="admin_styles_CI63495.php" method="POST">
        <div class="color-grid">
            <div class="color-item">
                <label for="h1_color">H1 Heading Color</label>
                <input type="color" id="h1_color" name="h1_color" value="<?php echo e($theme['h1_color']); ?>">
            </div>

            <div class="color-item">
                <label for="h2_color">H2 Heading Color</label>
                <input type="color" id="h2_color" name="h2_color" value="<?php echo e($theme['h2_color']); ?>">
            </div>

            <div class="color-item">
                <label for="h3_color">H3 Heading Color</label>
                <input type="color" id="h3_color" name="h3_color" value="<?php echo e($theme['h3_color']); ?>">
            </div>

            <div class="color-item">
                <label for="p_color">Paragraph (&lt;p&gt;) Text Color</label>
                <input type="color" id="p_color" name="p_color" value="<?php echo e($theme['p_color']); ?>">
            </div>

            <div class="color-item">
                <label for="header_color">Header Background Color</label>
                <input type="color" id="header_color" name="header_color" value="<?php echo e($theme['header_color']); ?>">
            </div>

            <div class="color-item">
                <label for="body_color">Body Background Color</label>
                <input type="color" id="body_color" name="body_color" value="<?php echo e($theme['body_color']); ?>">
            </div>

            <div class="color-item">
                <label for="footer_color">Footer Background Color</label>
                <input type="color" id="footer_color" name="footer_color" value="<?php echo e($theme['footer_color']); ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-blue">Save Color Settings</button>
        <button type="submit" name="reset_defaults" value="1" class="btn btn-gray">Reset to Default Colors</button>
        <a class="btn btn-green" href="home_CI63495.php" target="_blank">Preview Public Site</a>
    </form>
</div>

</div>
<script src="script_CI63495.js"></script>
</body>
</html>