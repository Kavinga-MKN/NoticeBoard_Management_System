<?php
session_start();
include "db.php";

$message = "";
$error = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usernameOrEmail = $_POST["username"];

    $sql = "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        $message = "A password reset link has been sent to your registered email.";
    } else {
        $error = "No account found with that username or email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forget Password | NoticeBoard</title>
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
                👤 <span><strong>For Students</strong><br>Recover your password via email</span>
            </div><br>
            <div>
                🛡️ <span><strong>For Administrators</strong><br>Manage and publish announcements</span>
            </div>
        </div>
    </div>

   
    <div class="right-panel">
        <div class="login-box">

            <h2 class="login-title">Forgot Password?</h2>
            <p class="login-subtitle">Enter your username or email to reset your password</p>

            <?php if ($message): ?>
                <p style="color:green;text-align:center;"><?php echo $message; ?></p>
            <?php endif; ?>
            <?php if ($error): ?>
                <p style="color:red;text-align:center;"><?php echo $error; ?></p>
            <?php endif; ?>

            <!-- FORGET PASSWORD FORM -->
            <form method="POST">
                <label>Username or Email</label>
                <input type="text" name="username" placeholder="Enter your username or email" required>

                <button type="submit" class="login-btn">
                    Send Reset Link
                </button>
            </form>

            <p class="contact">
                Remembered your password? <a href="login.php">Sign In</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>
