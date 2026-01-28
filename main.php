<?php
session_start();
include "db.php";

$latestNotices = $conn->query("
    SELECT title, content, category, created_at
    FROM notices
    ORDER BY created_at DESC
    LIMIT 4
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NoticeBoard Management System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="logo-box">
        <div class="logo-icon">🎓</div>
        <div class="logo-text">
            <span class="logo-title">NoticeBoard</span>
            <span class="logo-subtitle">Management System</span>
        </div>
    </div>
    <nav>
        <a href="#home" class="active">Home</a>
        <a href="#notices">Notices</a>
        <a href="login.php"><button class="login-btn">Login</button></a>
    </nav>
</header>

<section class="hero" id="home">
    <h1>Stay Informed,<br><span>Stay Connected</span></h1>
    <p>Your centralized hub for campus announcements, examination updates, event notifications, and important notices.</p>
    <div class="hero-buttons">
        <a href="login.php"><button class="primary">Get Started →</button></a>
        <a href="#notices"><button class="secondary">View All Notices</button></a>
    </div>
</section>



<section class="features">
    <h2>Everything You Need</h2>
    <p class="subtitle">A comprehensive notice management system designed for educational institutions.</p>

    <div class="feature-grid">
        <div class="card">🔔<h3>Real-time Updates</h3><p>Instant notifications for new announcements.</p></div>
        <div class="card">🔐<h3>Secure Access</h3><p>Role-based authentication ensures security.</p></div>
        <div class="card">🏢<h3>Department Filtering</h3><p>View notices specific to your department.</p></div>
        <div class="card">🗂️<h3>Archive & Search</h3><p>Search through past notices easily.</p></div>
    </div>
</section>

<section class="latest" id="notices">
    <div class="section-header">
        <h2>Latest Notices</h2>
        <a href="login.php"><button class="view-btn">View All →</button></a>
    </div>

    <div class="notice-grid">

<?php
if ($latestNotices && $latestNotices->num_rows > 0) {

    while ($row = $latestNotices->fetch_assoc()) {
$category = htmlspecialchars($row['category']);
        echo "
        <div class='notice-card'>
		    <span class='tag $category'>".$row['category']."</span>
            <h3>{$row['title']}</h3>
            <p>{$row['content']}</p>
        </div>
        ";
    }

} else {
    echo "<p>No notices available.</p>";
}
?>

    </div>
</section>


<footer><h3>University of Vavuniya</h3></footer>



<script src="script.js"></script>
</body>
</html>






