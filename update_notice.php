<?php
session_start();
include 'db.php';


if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = (int)$_GET['id']; 

$stmt = $conn->prepare("SELECT * FROM notices WHERE notice_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$notice = $result->fetch_assoc();

if (!$notice) {
    header("Location: admin_dashboard.php");
    exit();
}


if (isset($_POST['update'])) {

    $title      = $_POST['title'];
    $category   = $_POST['category'];
    $department = $_POST['department'];
    $content    = $_POST['content'];

    /* ---------- FILE UPLOAD ---------- */
    $attachment = $notice['attachment']; // keep old file

    if (!empty($_FILES['attach']['name'])) {
        $fileName = time() . "_" . basename($_FILES['attach']['name']);
        move_uploaded_file($_FILES['attach']['tmp_name'], "uploads/" . $fileName);
        $attachment = $fileName;
    }

    $stmt = $conn->prepare(
        "UPDATE notices 
         SET title=?, category=?, target_department=?, content=?, attachment=? 
         WHERE notice_id=?"
    );

    $stmt->bind_param(
        "sssssi",
        $title,
        $category,
        $department,
        $content,
        $attachment,
        $id
    );

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Notice | NoticeBoard</title>
<link rel="stylesheet" href="post_notice.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">
        <div class="logo-icon">🎓</div>
        <div>
            <h3>NoticeBoard</h3>
            <span>Management System</span>
        </div>
    </div>

    <nav>
        <a href="main.php">Home</a>
        <a href="admin_dashboard.php">Dashboard</a>
        <a class="active">Update Notice</a>
    </nav>

    <div class="nav-right">
        <a href="login.php"><button class="logout">Logout</button></a>
    </div>
</header>

<!-- MAIN -->
<main class="container">

<section class="page-header">
    <h1>Update Notice</h1>
    <p>Edit and update the selected notice</p>
</section>

<section class="card">

<form action="update_notice.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

<!-- TITLE -->
<div class="form-group">
    <label>Notice Title *</label>
    <input type="text" name="title"
           value="<?= htmlspecialchars($notice['title']) ?>" required>
</div>

<!-- CATEGORY & DEPARTMENT -->
<div class="form-row">

<div class="form-group">
    <label>Category *</label>
    <select name="category" required>
        <option <?= $notice['category']=="General"?"selected":"" ?>>General</option>
        <option <?= $notice['category']=="Examination"?"selected":"" ?>>Examination</option>
        <option <?= $notice['category']=="Event"?"selected":"" ?>>Event</option>
        <option <?= $notice['category']=="Urgent"?"selected":"" ?>>Urgent</option>
    </select>
</div>

<div class="form-group">
    <label>Target Department</label>
    <select name="department">
        <option <?= $notice['target_department']=="All Departments"?"selected":"" ?>>All Departments</option>
        <option <?= $notice['target_department']=="Faculty of Technological Studies"?"selected":"" ?>>
            Faculty of Technological Studies
        </option>
        <option <?= $notice['target_department']=="Faculty of Applied Science"?"selected":"" ?>>
            Faculty of Applied Science
        </option>
        <option <?= $notice['target_department']=="Faculty of Management"?"selected":"" ?>>
            Faculty of Management
        </option>
    </select>
</div>

</div>

<!-- CONTENT -->
<div class="form-group">
    <label>Notice Content *</label>
    <textarea name="content" required><?= $notice['content'] ?></textarea>
</div>

<!-- ATTACHMENT -->
<div class="form-group">
    <label>Attachment (Optional)</label>

    <?php if ($notice['attachment']): ?>
        <p>Current File: <b><?= $notice['attachment'] ?></b></p>
    <?php endif; ?>

    <input type="file" name="attach"
           accept=".pdf,.doc,.docx,.jpg,.png">
</div>

<!-- BUTTONS -->
<div class="actions">
    <a href="admin_dashboard.php" class="btn-outline">Cancel</a>
    <button type="submit" name="update" class="btn-primary">Update Notice</button>
</div>

</form>
</section>
</main>

</body>
</html>
