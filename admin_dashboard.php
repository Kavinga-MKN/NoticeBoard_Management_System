<?php
session_start();
include "db.php";




// Total Notices
$totalNotices = 0;
$q1 = $conn->query("SELECT notice_id FROM notices");
if ($q1) $totalNotices = $q1->num_rows;


$urgentNotices = 0;
$q2 = $conn->query("SELECT notice_id FROM notices WHERE category='Urgent'");
if ($q2) $urgentNotices = $q2->num_rows;


$thisWeek = 0;
$q3 = $conn->query("
    SELECT notice_id FROM notices 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
");
if ($q3) $thisWeek = $q3->num_rows;


$notices = $conn->query("
    SELECT notice_id, title, category, created_at 
    FROM notices 
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | NoticeBoard</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>


<header class="navbar">
    <div class="logo-box">
        <div class="logo-icon">🎓</div>
        <div>
            <div class="logo-title">NoticeBoard</div>
            <div class="logo-subtitle">Management System</div>
        </div>
    </div>

    <nav>
        <a href="main.php">Home</a>
        <a class="active" href="#">Dashboard</a>
		<a href="manage_students.php">Manage Students</a>
        <a href="post_notice.php">Post Notice</a>
    </nav>

    <div class="nav-right">
        <span class="bell">🔔</span>
        <a href="login.php" class="logout">Logout</a>
    </div>
</header>

<!-- MAIN -->
<main class="container">

<!-- HEADER -->
<div class="page-header">
    <div>
        <h1>Admin Dashboard</h1>
        <p>Manage notices and view analytics</p>
    </div>
    <a href="post_notice.php" class="primary-btn">＋ Post New Notice</a>
</div>

<!-- STATS -->
<section class="stats">
    <div class="stat-card">
        <h4>Total Notices</h4>
        <h2><?= $totalNotices ?></h2>
    </div>

    <div class="stat-card">
        <h4>Urgent Notices</h4>
        <h2><?= $urgentNotices ?></h2>
    </div>

    <div class="stat-card">
        <h4>This Week</h4>
        <h2><?= $thisWeek ?></h2>
    </div>

</section>


<section class="content-grid">


<div class="card large">
    <div class="card-header">
        <h3>All Notices</h3>
        <span><?= $totalNotices ?> total</span>
    </div>

    <table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

<?php
if ($notices->num_rows > 0) {
    while ($row = $notices->fetch_assoc()) {
        echo "<tr>
                <td>{$row['title']}</td>
                <td>{$row['category']}</td>
                <td>" . date('d M Y', strtotime($row['created_at'])) . "</td>
                <td>
                    <a href='view_notice.php?id={$row['notice_id']}'>👁</a>
                    <a href='update_notice.php?id={$row['notice_id']}'>✏</a>
                    <a href='delete.php?id={$row['notice_id']}' 
                       onclick=\"return confirm('Delete this notice?')\">🗑</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>0 results</td></tr>";
}
?>

    </tbody>
</table>

</div>


<div class="side-panel">

    <div class="card">
        <h3>Quick Actions</h3>
        <a href="post_notice.php" class="action-btn outline">＋ Post New Notice</a>
        <a href="urgent_post_notice.php" class="action-btn danger">⛔ Post Urgent Notice</a>
    </div>

</div>


    

</div>

</section>
</main>

</body>
</html>



