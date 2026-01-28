<?php
include 'db.php';

// Initialize error variable
$error = '';

// Get student record
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$result = $conn->query("SELECT * FROM users WHERE id = $id");

if (!$result) {
    die("Query failed: " . $conn->error);
}

$student = $result->fetch_assoc();

if (!$student) {
    header("Location: manage_students.php");
    exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate inputs
    if (empty($username) || empty($email)) {
        $error = "Username and email cannot be empty.";
    } else {
        if (!empty($password)) {
            // Update with password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
            if (!$stmt) {
                $error = "Prepare failed: " . $conn->error;
            } else {
                $stmt->bind_param("sssi", $username, $email, $hashedPassword, $id);
            }
        } else {
            // Update without password
            $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
            if (!$stmt) {
                $error = "Prepare failed: " . $conn->error;
            } else {
                $stmt->bind_param("ssi", $username, $email, $id);
            }
        }

        // Execute if stmt is valid
        if (!empty($stmt)) {
            if ($stmt->execute()) {
                header("Location: manage_students.php");
                exit();
            } else {
                $error = "Update failed: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="add_students.css">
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
        <a href="manage_students.php" class="active">Manage Students</a>
        <a href="post_notice.php">Post Notice</a>
    </nav>

    <div class="nav-right">
        <a href="logout.php"><button class="logout">Logout</button></a>
    </div>
</header>

<!-- MAIN -->
<main class="container">
    <section class="card">
        <div class="page-header">
            <h1>Edit Student</h1>
            <p>Update student details below</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="edit_student.php?id=<?= $id ?>" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($student['username']) ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
            </div>

            <div class="form-group">
                <label>Password <small>(leave blank to keep current)</small></label>
                <input type="password" name="password">
            </div>

            <div class="actions">
                <a href="manage_students.php" class="btn-outline">Cancel</a>
                <button type="submit" name="update" class="btn-primary">Update Student</button>
            </div>
        </form>
    </section>
</main>

</body>
</html>