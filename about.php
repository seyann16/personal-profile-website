<?php
$pageTitle = "About Me - My Profile";
include 'includes/header.php';
include 'includes/config.php';

$stmt = $pdo->query("SELECT * FROM profile_info ORDER BY id DESC LIMIT 1");
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<section class="hero">
    <h1>About Me</h1>
    <div class="about-content">
        <div class="about-text">
            <h2><?php echo htmlspecialchars($profile['full_name']); ?></h2>
            <p class="job-title"><?php echo htmlspecialchars($profile['job_title']); ?></p>
            <p class="location">📍 <?php echo htmlspecialchars($profile['location']); ?></p>
            <p class="bio"><?php echo htmlspecialchars($profile['bio']); ?></p>

            <h3>My Journey</h3>
            <p>I'm currently learning full-stack development and building projects to strengthen my skills. This profile page is my first step in creating dynamic web applications.</p>
        
            <h3>Current Focus</h3>
            <ul>
                <li>Mastering HTML, CSS, and JavaScript Fundamentals</li>
                <li>Learning PHP for server-side development</li>
                <li>Understanding MySQL database management</li>
                <li>Building practical projects</li>
            </ul>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>