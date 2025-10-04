<?php
$pageTitle = "Contact - My Profile";
include 'includes/header.php';
include 'includes/config.php';

$stmt = $pdo->query("SELECT * FROM profile_info ORDER BY id DESC LIMIT 1");
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

$messageSent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simple form handling - in real project, we'd validate and sanitize!
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    $messageSent = true;
}
?>

<section class="hero">
    <h1>Get In Touch</h1>

    <?php if ($messageSent): ?>
        <div class="alert success">
            <p>Thank you for your message! I'll get back to you soon.</p>
        </div>
    <?php endif; ?>

    <div class="contact-content">
        <div class="contact-info">
            <h2>Contact Information</h2>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($profile['email']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($profile['location']); ?></p>
        </div>
    </div>

    <form class="contact-form" method="POST">
        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">Your Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea name="message" id="message" rows="5" required></textarea>
        </div>

        <button type="submit" class="btn">Send Message</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>