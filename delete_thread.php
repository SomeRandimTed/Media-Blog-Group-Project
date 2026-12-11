
<?php
session_start();

require_once 'db_connect.php';
require_once 'paginationHelpers.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: home.php");
    exit();
}

$thread_id = (int)($_POST['thread_id'] ?? 0);

if ($thread_id < 1) {
    die("Invalid post.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT threads.user_id, sections.section
     FROM threads
     JOIN sections ON threads.section_id = sections.id
     WHERE threads.id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $thread_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$thread = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$thread) {
    die("Post not found.");
}

$user_id = (int)$_SESSION['user_id'];

$is_admin = isset($_SESSION['username']) &&
            isAdmin($conn, $_SESSION['username']);

$is_owner = $user_id === (int)$thread['user_id'];

if (!$is_admin && !$is_owner) {
    die("You do not have permission to delete this post.");
}

// Delete post
$delete_stmt = mysqli_prepare(
    $conn,
    "DELETE FROM threads WHERE id = ?"
);

mysqli_stmt_bind_param($delete_stmt, "i", $thread_id);

if (mysqli_stmt_execute($delete_stmt)) {
    $section = $thread['section'];

    mysqli_stmt_close($delete_stmt);
    mysqli_close($conn);

    header("Location: main.php?section=" . urlencode($section));
    exit();
}

mysqli_stmt_close($delete_stmt);
mysqli_close($conn);

die("Error deleting post.");
?>
