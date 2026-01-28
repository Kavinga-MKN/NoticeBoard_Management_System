<?php

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $role = "student";

    // Insert query
    $sql = "INSERT INTO users (username, email, password, role)
            VALUES ('$username','$email','$password','$role')";

   if ($conn->query($sql) === TRUE) {
        echo "New Student added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student | NoticeBoard</title>
    <link rel="stylesheet" href="post_notice.css">
</head>
<body>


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
        <a class="active">Add Student</a>
    </nav>

    <div class="nav-right">
        <a href="login.php"><button class="logout">Logout</button></a>
    </div>
</header>

<!-- ================= MAIN ================= -->
<main class="container">

    <!-- PAGE HEADER -->
    <section class="page-header">
        <h1>Add New Student</h1>
        <p>Create a student account</p>
    </section>

    <!-- FORM CARD -->
    <section class="card">
        <h2>Student Details</h2>
        <p class="subtext">All fields are required</p>

        <form method="POST">

            <!-- USERNAME -->
            <div class="form-group">
                <label>Username *</label>
                <input type="text" name="username" required>
            </div>

            <!-- EMAIL -->
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" required>
            </div>

            <!-- BUTTONS -->
            <div class="actions">
                <button type="reset" class="btn-outline">Clear</button>
                <button type="submit" class="btn-primary">Add Student</button>
            </div>

        </form>
    </section>

</main>

</body>
</html>