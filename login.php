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
            header("Location: profile.php");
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
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST" action="login.php">
        <h2>Login</h2>
        
        <?php if ($error_message !== ""): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <input type="text" name="user_input" placeholder="Email or Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Log In</button>
        
        <p>Don't have an account? <a href="register.php">Create one</a></p>
        <p>Just browsing? <a href="index.php">Continue as Guest</a></p>
    </form>
</body>
</html>