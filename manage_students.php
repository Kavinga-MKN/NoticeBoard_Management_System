<?php

include 'db.php';

$students = $conn->query("SELECT id, username, email FROM users WHERE role = 'student'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <link rel="stylesheet" href="manage_students.css">
</head>
<body>

<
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
        <a class="active">Manage Students</a>
		<a href="post_notice.php">Post Notice</a>
    </nav>

    <div class="nav-right">
        <a href="login.php"><button class="logout">Logout</button></a>
    </div>
</header>

<!-- MAIN -->
<main class="container">

    <!-- HEADER + ADD BUTTON -->
    <section class="card">
        <div class="card-header">
            <div>
                <h2>Manage Students</h2>
                <p class="subtext">View, update or delete students</p>
            </div>

            <a href="add_students.php">
                <button class="btn-primary">+ Add Student</button>
            </a>
        </div>
    </section>

    <!-- STUDENT LIST -->
    <section class="card" style="margin-top:20px;">
        <h2>Student List</h2>

        <table class="data-table">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>

            <?php while ($row = $students->fetch_assoc()): ?>
            <tr>
                <form method="POST">
                    <td><?= $row['id'] ?></td>
                    <td>
                        <input type="text" name="username" value="<?= $row['username'] ?>" required>
                    </td>
                    <td>
                        <input type="email" name="email" value="<?= $row['email'] ?>" required>
                    </td>
                    <td class="actions-col">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <a href="update_students.php?id=<?= $row['id'] ?>" class="btn-outline">Update</a>

						<a href='delete_students.php?id=<?= $row['id'] ?>'
                           onclick='return confirm("Are you sure?")'
                           class="btn-outline danger">
                           Delete
                        </a>


                    </td>
                </form>
            </tr>
            <?php endwhile; ?>
        </table>
    </section>

</main>

</body>
</html>