
<?php

session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Please log in before commenting.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $content = $_POST['content'];
    $thread_id = $_POST['thread_id'];
    $user_id = $_SESSION['user_id'];

    $content = mysqli_real_escape_string($conn, $content);

    $sql = "INSERT INTO comments (thread_id, user_id, content)
            VALUES ('$thread_id', '$user_id', '$content')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "Comment successfully posted!";
        echo "<br><br><a href='main.php'>Return to Main Feed</a>";
    } else {
        echo "Error posting comment.";
    }

    mysqli_close($conn);

} else {
    echo "Please submit a comment.";
}

?>

<style>
    body {
        font-family: Verdana, Arial, sans-serif;
        background-color: #121212;
        color: #e4e6eb;
        margin: 30px;
    }

    a {
        color: #4ea8de;
    }
</style>
