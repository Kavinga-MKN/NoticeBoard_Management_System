<?php
session_start();
include 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title      = $_POST['title'];
    $category   = $_POST['category'];
    $department = $_POST['department'] ?? 'All Departments';
    $content    = $_POST['content'];
    $created_by = $_SESSION['user_id']; // fixed session key

    /*FILE UPLOAD  */
    $attachment = NULL;
    $uploadDir = "uploads/";

    // Create folder if not exists
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (!empty($_FILES['attach']['name'])) {
        $fileName = time() . "_" . basename($_FILES['attach']['name']);
        $tmpName  = $_FILES['attach']['tmp_name'];

        if (!move_uploaded_file($tmpName, $uploadDir . $fileName)) {
            die("Error uploading file.");
        }
        $attachment = $fileName;
    }

   
    $sql = "INSERT INTO notices (title, category, target_department, content, attachment, created_by) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssi",
        $title,
        $category,
        $department,
        $content,
        $attachment,
        $created_by
    );

    if ($stmt->execute()) {
        echo "New notice published successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post New Notice | NoticeBoard</title>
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
		<a href="manage_students.php">Manage Students</a>
        <a class="active">Post Notice</a>
    </nav>

    <div class="nav-right">
        <div class="bell">🔔</div>
       <a href="login.php"> <button class="logout">Logout</button></a>
    </div>
</header>


<main class="container">

   
    <section class="page-header">
        <h1>Post New Notice</h1>
        <p>Create and publish a new announcement for students</p>
    </section>

    
    <section class="card">
        <h2>Notice Details</h2>
        <p class="subtext">Fill in the details below. Fields marked with <b>*</b> are required.</p>

        <form action="post_notice.php" method="POST" enctype="multipart/form-data">

            
            <div class="form-group">
                <label>Notice Title *</label>
                <input type="text" placeholder="Enter a clear and descriptive title" name="title" required>
            </div>

            
            <div class="form-row">
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select category</option>
                        <option>General</option>
                        <option>Examination</option>
                        <option>Event</option>
                        <option>Urgent</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Target Department</label>
                    <select name= "department">
                        <option>All Departments</option>
                        <option>Faculty of Technological Studies</option>
                        <option>Faculty of Applied Science</option>
                        <option>Faculty of Business Studies</option>
                    </select>
                </div>
            </div>

            
            <div class="form-group">
                <label>Notice Content *</label>
                <textarea id="content" placeholder="Write the full notice content here..." name ="content" required></textarea>
                <small id="charCount">0 characters</small>
            </div>
			
			<!-- ATTACHMENTS -->
            <div class="form-group">
        <label>Attachment (Optional)</label>
        <input type="file" name="attach">
    </div>
	      
		    
	

            
            <div class="actions">
                <button type="button" class="btn-outline">Cancel</button>
                <button type="submit" class="btn-primary">Publish Notice</button>
            </div>

        </form>
    </section>

</main>

<script src="post_notice.js"></script>
</body>
</html>
