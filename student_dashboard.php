<?php
session_start();
include 'db.php';




if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}




$totalNotices = 0;
$q1 = $conn->query("SELECT notice_id FROM notices");
if ($q1) $totalNotices = $q1->num_rows;


$categories = ['Urgent', 'Examination', 'Event', 'General'];
$categoryCounts = [];

foreach ($categories as $cat) {
    $count = 0;
    $q = $conn->query("SELECT notice_id FROM notices WHERE category='$cat'");
    if ($q) $count = $q->num_rows;
    $categoryCounts[$cat] = $count;
}





$thisWeek = 0;
$q2 = $conn->query("
    SELECT notice_id FROM notices 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
");
if ($q2) $thisWeek = $q2->num_rows;





$notices = $conn->query("
    SELECT n.notice_id, n.title, n.content, n.category,
           n.target_department, n.created_at, u.username
    FROM notices n
    LEFT JOIN users u ON n.created_by = u.id
    ORDER BY n.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard | NoticeBoard</title>
<link rel="stylesheet" href="student_dashboard.css">
</head>
<body>


<header class="navbar">
    <div class="logo">
        <div class="logo-icon">🎓</div>
        <div>
            <strong>NoticeBoard</strong><br>
            <span>Management System</span>
        </div>
    </div>

    <nav>
        <a href="main.php">Home</a>
        <a class="active" href="#">My Dashboard</a>
    </nav>

    <div class="nav-actions">
        <div class="bell">🔔 <span><?= $totalNotices ?></span></div>
        <form method="POST" style="display:inline;">
            <button name="logout" class="logout">Logout</button>
        </form>
    </div>
</header>


<main class="container">
    <h1>Student Dashboard</h1>
    <p class="subtitle">View and filter announcements from your institution</p>

    <div class="layout">

        
        <aside class="sidebar">
            <h3>Categories</h3>
            <ul class="category-list">
                <li class="active" data-filter="all">
                    All Notices <span><?= $totalNotices ?></span>
                </li>

                <?php foreach ($categories as $cat): ?>
                    <li data-filter="<?= strtolower($cat) ?>">
                        <?= $cat ?> <span><?= $categoryCounts[$cat] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="stats">
                <h3>Quick Stats</h3>

                <p>This Week <span><?= $thisWeek ?></span></p>
            </div>
        </aside>

        
        <section class="content">

            <div class="filters">
                <input type="text" id="searchInput" placeholder="Search notices...">

                <select id="categoryFilter">
                    <option value="all">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= strtolower($cat) ?>"><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>

                <select id="departmentFilter">
                    <option value="all">All Departments</option>
                    <option value="faculty of technological studies">Faculty of Technological Studies</option>
                    <option value="faculty of applied science">Faculty of Applied Science</option>
                    <option value="faculty of management">Faculty of Bussiness Studies</option>
                </select>
            </div>

            <h2>Notices</h2>

            <?php if ($notices && $notices->num_rows > 0): ?>
                <?php while ($row = $notices->fetch_assoc()): ?>
                    <div class="notice-card"
                         data-category="<?= strtolower($row['category']) ?>"
                         data-department="<?= strtolower($row['target_department']) ?>">

                        <div class="tags">
                            <span><?= htmlspecialchars($row['category']) ?></span>
                            <span class="dept"><?= htmlspecialchars($row['target_department']) ?></span>
                        </div>

                        <h3>
                            <a href="view_notice.php?id=<?= $row['notice_id'] ?>" class="notice-link">
                                <?= htmlspecialchars($row['title']) ?>
                            </a>
                        </h3>

                        <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>

                        <div class="meta">
                            
                            <span>📅 <?= date('M d, Y', strtotime($row['created_at'])) ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No notices found.</p>
            <?php endif; ?>

        </section>

    </div>
</main>

<script src="student_dashboard.js"></script>
</body>
</html>
