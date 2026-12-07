<?php
$pageTitle = 'Contact Us';
require_once 'public_header_CI63495.php';

$successMsg = '';
$errorMsg = '';
$name = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    if ($name === '' || $email === '' || $message === '') {
        $errorMsg = 'All fields are required. Please fill in your name, email, and message.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare("INSERT INTO Contact_CI63495 (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        if ($stmt->execute()) {
            $successMsg = 'Thank you for reaching out! Your message has been received and our team will review it soon.';
            $name = '';
            $email = '';
            $message = '';
        } else {
            $errorMsg = 'Something went wrong while saving your message. Please try again.';
        }
        $stmt->close();
    }
}
?>

<div class="card-box">
    <h2>Contact Us</h2>
    <p>Have a question about our menu, hours, or catering options? Send us a message using the form below.</p>

    <?php if ($successMsg !== ''): ?>
        <div class="alert alert-success"><?php echo e($successMsg); ?></div>
    <?php endif; ?>

    <?php if ($errorMsg !== ''): ?>
        <div class="alert alert-error"><?php echo e($errorMsg); ?></div>
    <?php endif; ?>

    <form id="contactForm" action="contact_CI63495.php" method="POST" novalidate>
        <div class="form-group">
            <label for="contact_name">Your Name</label>
            <input type="text" id="contact_name" name="name" value="<?php echo e($name); ?>" required>
        </div>

        <div class="form-group">
            <label for="contact_email">Your Email</label>
            <input type="email" id="contact_email" name="email" value="<?php echo e($email); ?>" required>
        </div>

        <div class="form-group">
            <label for="contact_message">Message</label>
            <textarea id="contact_message" name="message" required><?php echo e($message); ?></textarea>
        </div>

        <button type="submit" class="btn btn-green">Send Message</button>
    </form>
</div>

<div class="card-box">
    <h3>Restaurant Hours &amp; Location</h3>
    <p>1000 Hilltop Circle, Baltimore, MD 21250 &mdash; Open Monday through Sunday, 11:00 AM to 9:00 PM.</p>
</div>

<?php require_once 'public_footer_CI63495.php'; ?>