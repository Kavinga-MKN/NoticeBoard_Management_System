<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];
    $role = $_POST["role"];


    $sql = "SELECT * FROM users WHERE (username = ? OR email = ?) AND password = ? AND role = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $username, $password, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["username"] = $user["username"];

 
        if ($role === "admin") {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: student_dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid login credentials";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NoticeBoard Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login-container">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="logo">
            <div class="logo-icon">🎓</div>
            <h1>NoticeBoard</h1>
            <p>Your centralized platform for campus announcements and notifications</p>
        </div>

        <div class="info">
            <div>
                👤 <span><strong>For Students</strong><br>View notices by department and category</span>
            </div><br>
            <div>
                🛡️ <span><strong>For Administrators</strong><br>Manage and publish announcements</span>
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="login-box">

            <h2 class="login-title">Welcome Back</h2>
            <p class="login-subtitle">Login to access your dashboard</p>

            <?php if ($error): ?>
                <p style="color:red;text-align:center;"><?php echo $error; ?></p>
            <?php endif; ?>

            
            <div class="role-switch">
                <button type="button" class="role active" id="studentBtn">👤 Student</button>
                <button type="button" class="role" id="adminBtn">🛡️ Admin</button>
            </div>

           
            <form method="POST">
                <input type="hidden" name="role" id="roleInput" value="student">

                <label id="userLabel">Student ID / username</label>
                <input type="text" id="userInput" name="username" placeholder="Enter your student ID or email">

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password">

                <div class="options">
                    <label class="remember">
                        <input type="checkbox"> Remember me
                    </label>
                    <a href="forget_password.php">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn" id="loginBtn">
                    Sign In as Student
                </button>
            </form>

            <p class="contact">
                Don't have an account? <a href="#">Contact Administrator</a>
            </p>

        </div>
    </div>

</div>

<script src="login.js"></script>
</body>
</html>
