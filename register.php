<?php
require_once 'db_connect.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_sql = "SELECT id FROM users WHERE email = '$email' OR username = '$username'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $error_message = "Username or email is already in use. Please choose another one.";
    } else {
        $is_admin = 0;
        // The first account named admin is granted administrator access
        if (strtolower($username) == 'admin') { 
            $is_admin = 1;
        }

        if ($error_message == "") {
            $sql = "INSERT INTO users (username, email, password, isAdmin)
                    VALUES ('$username', '$email', '$password', $is_admin)";

            if (mysqli_query($conn, $sql)) {
                header("Location: login.php");
                exit();
            } else {
                $error_message = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - The Otter Side</title>
    <link rel="icon" type="image/svg+xml" href="images/otter_logo.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="images/otter_logo.svg" alt="The Otter Side Logo" class="auth-logo">
                <h2>Create Account</h2>
            </div>

            <?php if ($error_message !== ""): ?>
                <p class="msg-error"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <form method="POST" action="register.php" class="auth-form">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Username" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>

                <button type="submit" class="btn-primary">Sign Up</button>
            </form>

            <div class="auth-links">
                <p>Already have an account? <a href="login.php">Log in here</a></p>
                <p>Just browsing? <a href="home.php">Continue as Guest</a></p>
            </div>
        </div>
    </main>
    <?php include "footer.php"; ?>
</body>
</html>