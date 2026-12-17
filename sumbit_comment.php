
<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Please log in before commenting.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $content = trim($_POST['content'] ?? '');
    $thread_id = (int)($_POST['thread_id'] ?? 0);
    $user_id = (int)$_SESSION['user_id'];
    $parent_comment_id = $_POST['parent_comment_id'] ?? '';

    if ($content == '' || $thread_id < 1) {
        die("Invalid comment.");
    }

    if ($parent_comment_id !== '') {
        if (!is_numeric($parent_comment_id) || $parent_comment_id < 1) {
            die("Invalid parent comment.");
        }

        $parent_comment_id = (int)$parent_comment_id;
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

    $thread_result = mysqli_query(
        $conn,
        "SELECT isClosed FROM threads WHERE id = $thread_id LIMIT 1"
    );
    if (!$thread_result) {
        die("Unable to verify whether this post is open.");
    }

    $thread = mysqli_fetch_assoc($thread_result);
    if (!$thread) {
        die("Invalid thread.");
    }
    if ((bool)$thread['isClosed']) {
        die("This post is closed and cannot accept new comments.");
    }

    $content = mysqli_real_escape_string($conn, $content);

    if ($parent_comment_id !== '') {
        // Check that the parent comment belongs to this post
        $check = mysqli_query($conn,
            "SELECT id FROM comments
             WHERE id = $parent_comment_id
             AND thread_id = $thread_id");

        if (!$check || mysqli_num_rows($check) == 0) {
            die("Invalid parent comment.");
        }

        $sql = "INSERT INTO comments
                (thread_id, user_id, content, parent_comment_id)
                VALUES ($thread_id, $user_id, '$content', $parent_comment_id)";
    } else {
        $sql = "INSERT INTO comments
                (thread_id, user_id, content)
                VALUES ($thread_id, $user_id, '$content')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: postSection.php?id=" . $thread_id);
        exit();
    } else {
        echo "Error posting comment.";
    }

    mysqli_close($conn);

} else {
    echo "Please submit a comment.";
}
?>
