<?php
session_start();
include 'db.php';


if (!isset($_GET['id'])) {
    header("Location: student_dashboard.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT n.title, n.content, n.category, n.target_department,
           n.created_at, u.username
    FROM notices n
    LEFT JOIN users u ON n.created_by = u.id
    WHERE n.notice_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Notice not found.");
}

$notice = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Notice | NoticeBoard</title>
<link rel="stylesheet" href="view_notice.css">
</head>
<body>

<!-- NAVBAR -->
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
        <a href="student_dashboard.php"><button class="logout">Back</button></a>
        <form method="POST" style="display:inline;">
         <a href="login.php">   <button name="logout" class="logout">Logout</button></a>
        </form>
    </div>
</header>

<!-- CONTENT -->
<main class="container">
    <div class="notice-view">
        <div class="tags">
            <span class="tag category"><?=$notice['category'] ?></span>
            <span class="tag dept"><?=$notice['target_department'] ?></span>
        </div>

        <h1><?= $notice['title'] ?></h1>

        <div class="meta">
            <span>👤 <?= $notice['username'] ?></span>
            <span>📅 <?= date("M d, Y", strtotime($notice['created_at'])) ?></span>
        </div>

        <div class="content">
            <?= $notice['content'] ?>
        </div>
    </div>
</main>

</body>
</html>
