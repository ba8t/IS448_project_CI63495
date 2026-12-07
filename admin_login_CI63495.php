<?php
session_start();
require_once 'db_CI63495.php';

// If already logged in, send straight to dashboard
if (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_dashboard_CI63495.php');
    exit();
}

// First-run setup: replace 'NEEDS_INIT' with a genuine PHP password_hash() for the demo admin account
$initCheck = $conn->prepare("SELECT admin_id, password_hash FROM AdminUser_CI63495 WHERE username = 'admin' LIMIT 1");
$initCheck->execute();
$initRes = $initCheck->get_result();
if ($initRow = $initRes->fetch_assoc()) {
    if ($initRow['password_hash'] === 'NEEDS_INIT') {
        $hashed = password_hash('IS448Demo2026!', PASSWORD_DEFAULT);
        $upd = $conn->prepare("UPDATE AdminUser_CI63495 SET password_hash = ? WHERE admin_id = ?");
        $upd->bind_param("si", $hashed, $initRow['admin_id']);
        $upd->execute();
        $upd->close();
    }
}
$initCheck->close();

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } else {
        $stmt = $conn->prepare("SELECT admin_id, username, password_hash FROM AdminUser_CI63495 WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($user = $res->fetch_assoc()) {
            if (password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['admin_id'];
                $_SESSION['admin_username'] = $user['username'];
                $stmt->close();
                header('Location: admin_dashboard_CI63495.php');
                exit();
            }
        }
        $stmt->close();
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Retriever Grill</title>
    <link rel="stylesheet" href="style_CI63495.css">
</head>
<body class="admin-body">

<div class="login-wrapper">
    <h1>Login</h1>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form action="admin_login_CI63495.php" method="POST">
        <div class="form-group">
            <input type="text" name="username" placeholder="Username" value="<?php echo e($username); ?>" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-gray">Login</button>
    </form>

    <p style="margin-top: 18px; font-size: 13px;">
        <a href="home_CI63495.php">&larr; Back to Public Website</a>
    </p>
</div>

</body>
</html>