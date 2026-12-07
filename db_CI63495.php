<?php
// Database configuration for UMBC MariaDB server
$db_host = 'studentdb-maria.gl.umbc.edu';
$db_user = 'YOUR_UMBC_USERNAME';     // Replace with your UMBC GL username (e.g., jdoe1)
$db_pass = 'YOUR_DB_PASSWORD';       // Replace with your UMBC MariaDB password
$db_name = 'YOUR_UMBC_USERNAME';     // Usually identical to your UMBC GL username

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die('Database connection failed: ' . htmlspecialchars($conn->connect_error));
}

$conn->set_charset('utf8mb4');

// Helper function to load current site colors from SiteTheme_CI63495
function get_site_theme($conn) {
    $defaults = array(
        'h1_color'     => '#0a6814',
        'h2_color'     => '#0a6814',
        'h3_color'     => '#222222',
        'p_color'      => '#444444',
        'header_color' => '#ffffff',
        'body_color'   => '#f5f5f5',
        'footer_color' => '#0a6814'
    );

    $sql = "SELECT h1_color, h2_color, h3_color, p_color, header_color, body_color, footer_color
            FROM SiteTheme_CI63495
            WHERE theme_id = 1
            LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        return array_merge($defaults, $row);
    }

    return $defaults;
}

// Helper for safe HTML output
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
?>