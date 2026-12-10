<?php
session_start();
require_once 'db_connect.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = $_POST['user_input'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, password FROM users WHERE email = '$user_input' OR username = '$user_input'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: home.php");
            exit();
        } else {
            $error_message = "Invalid password.";
        }
    } else {
        $error_message = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - The Otter Side</title>
    <link rel="icon" type="image/svg+xml" href="images/otter_logo.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="images/otter_logo.svg" alt="The Otter Side Logo" class="auth-logo">
                <h2>Login</h2>
            </div>

            <?php if ($error_message !== ""): ?>
                <p class="msg-error"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php" class="auth-form">
                <label for="user_input">Email or Username</label>
                <input type="text" id="user_input" name="user_input" placeholder="Email or Username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>

                <button type="submit" class="btn-primary">Log In</button>
            </form>

            <div class="auth-links">
                <p>Don't have an account? <a href="register.php">Create one</a></p>
                <p>Just browsing? <a href="home.php">Continue as Guest</a></p>
            </div>
        </div>
    </main>
    <?php include "footer.php"; ?>
</body>
</html>