<?php
session_start();
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get thread ID
$thread_id = $_GET['thread_id'] ?? '';

if (!is_numeric($thread_id) || $thread_id < 1) {
    die("Invalid thread.");
}

$thread_result = mysqli_query(
    $conn,
    "SELECT isClosed FROM threads WHERE id = $thread_id LIMIT 1"
);
if (!$thread_result) {
    die("Unable to check post status.");
}

if (mysqli_num_rows($thread_result) == 0) {
    die("Invalid thread.");
}

$thread = mysqli_fetch_assoc($thread_result);

if ($thread['isClosed'] == 1) {
    die("This post is closed and cannot accept new comments.");
}

// Get parent comment ID (if replying)
$parent_comment_id = $_GET['parent_comment_id'] ?? '';

if ($parent_comment_id !== '' &&
    (!is_numeric($parent_comment_id) || $parent_comment_id < 1)) {
    die("Invalid comment.");
}

if ($parent_comment_id !== '') {
    $user_id = (int)$_SESSION['user_id'];
    $ban_result = mysqli_query(
        $conn,
        "SELECT isBanned FROM users WHERE id = $user_id LIMIT 1"
    );

    if (!$ban_result) {
        die("Unable to check account status.");
    }

    $user_status = mysqli_fetch_assoc($ban_result);
    if (!$user_status) {
        die("User account not found.");
    }

    if ($user_status['isBanned'] == 1) {
        die("Your account has been banned and cannot reply.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Comment</title>

    <style>
        body {
            font-family: Verdana, Arial, sans-serif;
            background-color: #121212;
            color: #e4e6eb;
            margin: 30px;
        }

        h1 {
            color: #e4e6eb;
        }

        .form-container {
            background-color: #1e1e1e;
            border: 1px solid #333333;
            border-radius: 4px;
            padding: 20px;
            max-width: 600px;
        }

        textarea {
            background-color: #121212;
            color: #e4e6eb;
            border: 1px solid #333333;
            border-radius: 4px;
            padding: 10px;
            width: 95%;
            min-height: 120px;
            font-family: Verdana, Arial, sans-serif;
        }

        label {
            color: #e4e6eb;
        }

        button {
            background-color: #4ea8de;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 10px 15px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.85;
        }

        a {
            color: #4ea8de;
        }
    </style>
</head>

<body>

<div class="form-container">

    <h1>
        <?php
        echo $parent_comment_id === ''
            ? 'Write a Comment'
            : 'Write a Reply';
        ?>
    </h1>

<form action="sumbit_comment.php" method="POST">
        
        <label>Your Message:</label>
        <br>

        <textarea name="content" required></textarea>

        <br><br>
        
        <input type="hidden" name="thread_id"
               value="<?php echo htmlspecialchars($thread_id); ?>">

        <input type="hidden" name="parent_comment_id"
               value="<?php echo htmlspecialchars($parent_comment_id); ?>">

        <button type="submit">
            <?php
            echo $parent_comment_id === ''
                ? 'Post Comment'
                : 'Post Reply';
            ?>
        </button>

    </form>

    <p><a href="main.php">Return to Main Feed</a></p>

</div>

</body>
</html>
