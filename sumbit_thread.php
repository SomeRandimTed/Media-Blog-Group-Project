<?php

session_start();
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Please log in before creating a post.");
}

// Check if form was actually submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Please submit a post.");
}

$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$reference_url = trim($_POST['reference_url'] ?? '');

if ($title == '' || $content == '') {
    die("Title and content are required.");
}

// Get logged-in user's ID
$user_id = (int) $_SESSION['user_id'];

// Protect user-submitted data
$title = mysqli_real_escape_string($conn, $title);
$content = mysqli_real_escape_string($conn, $content);
$reference_url = mysqli_real_escape_string($conn, $reference_url);

// put the post into database
$sql = "INSERT INTO threads
        (user_id, title, content, reference_url)
        VALUES ('$user_id', '$title', '$content', '$reference_url')";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Post Status</title>

    <style>
        body {
            font-family: Verdana, Arial, sans-serif;
            background-color: #121212;
            color: #e4e6eb;
            margin: 30px;
        }

        .message {
            background-color: #1e1e1e;
            border: 1px solid #333333;
            border-radius: 4px;
            padding: 20px;
            max-width: 600px;
        }

        a {
            color: #4ea8de;
        }
    </style>
</head>
<body>

    <div class="message">

        <?php
        if (mysqli_query($conn, $sql)) {
            echo "Post successfully created!";
            echo "<br><br><a href='main.php'>Return to Main Feed</a>";
        } else {
            echo "Error creating post.";
        }

        mysqli_close($conn);
        ?>

    </div>

</body>
</html>
