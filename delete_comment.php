
<?php
session_start();

require_once 'db_connect.php';
require_once 'paginationHelpers.php';

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: home.php");
    exit();
}

$comment_id = (int)($_POST['comment_id'] ?? 0);

if ($comment_id < 1) {
    die("Invalid comment.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT user_id, thread_id
     FROM comments
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $comment_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$comment = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$comment) {
    die("Comment not found.");
}

$user_id = (int)$_SESSION['user_id'];

$is_admin = isset($_SESSION['username']) &&
            isAdmin($conn, $_SESSION['username']);

$is_owner = $user_id === (int)$comment['user_id'];

if (!$is_admin && !$is_owner) {
    die("You do not have permission to delete this comment.");
}

// Delete the comment
$delete_stmt = mysqli_prepare(
    $conn,
    "DELETE FROM comments WHERE id = ?"
);

mysqli_stmt_bind_param($delete_stmt, "i", $comment_id);

$thread_id = (int)$comment['thread_id'];

if (mysqli_stmt_execute($delete_stmt)) {
    mysqli_stmt_close($delete_stmt);
    mysqli_close($conn);

    header("Location: postSection.php?id=" . $thread_id);
    exit();
}

mysqli_stmt_close($delete_stmt);
mysqli_close($conn);

die("Error deleting comment.");
?>
