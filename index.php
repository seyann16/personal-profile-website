<?php
$pageTitle = "Home - My Profile";
include 'includes/header.php';
include 'includes/config.php';

// Fetch profile data from database
$stmt = $pdo->query("SELECT * FROM profile_info ORDER BY id DESC LIMIT 1");
// Returns an associative array
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<section>
    <h1>Hello, I'm <?php echo htmlspecialchars($profile['full_name']);?></h1>
    <p class="job-title"><?php echo htmlspecialchars($profile['job_title']); ?></p>
    <p class="bio"><?php echo htmlspecialchars($profile['bio']); ?></p>
</section>

<section class="skills">
    <h2>My Skills</h2>
    <div class="skills-grid">
        <div class="skill-card">
            <h3>HTML/CSS</h3>
            <p>Building responsive web interfaces</p>
        </div>
        <div class="skill-card">
            <h3>Javascript</h3>
            <p>Creating interactive experiences</p>
        </div>
        <div class="skill-card">
            <h3>PHP</h3>
            <p>Server-side programming</p>
        </div>
        <div class="skill-card">
            <h3>MySQL</h3>
            <p>Database management</p>
        </div>
    </div>
</section>

<!-- Includes the footer section -->
<?php include 'includes/footer.php'; ?>