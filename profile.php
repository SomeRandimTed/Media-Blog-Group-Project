<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
        <p>This is your private profile.</p>
        <a href="logout.php">Log Out</a>
    </div>
</body>
</html>