
<?php
session_start();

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

    <h1>Write a Comment</h1>

    <form action="submit_comment.php" method="POST">

        <label>Your Comment:</label>
        <br>

        <textarea name="content" required></textarea>

        <br><br>

        <input type="hidden" name="thread_id"
               value="<?php echo htmlspecialchars($thread_id); ?>">

        <button type="submit">Post Comment</button>

    </form>

    <p><a href="main.php">Return to Main Feed</a></p>

</div>

</body>
</html>
