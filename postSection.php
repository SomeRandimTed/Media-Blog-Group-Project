
<?php
session_start();
require_once 'db_connect.php';
require_once 'paginationHelpers.php';

$thread_id = 0;
if (isset($_GET['id'])) {
    $thread_id = (int)$_GET['id'];
} elseif (isset($_GET['thread_id'])) {
    $thread_id = (int)$_GET['thread_id'];
}

$error_message = "";
$is_banned = false;

if (isset($_SESSION['user_id'])) {
    $current_user_id = (int)$_SESSION['user_id'];
    $ban_result = mysqli_query(
        $conn,
        "SELECT isBanned FROM users WHERE id = $current_user_id LIMIT 1"
    );

    if (!$ban_result) {
        die("Unable to check account status.");
    }

    $user_status = mysqli_fetch_assoc($ban_result);
    if (!$user_status) {
        die("User account not found.");
    }

    $is_banned = $user_status['isBanned'] == 1;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $thread_id > 0) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $comment_text = trim($_POST['content'] ?? '');
    if ($is_banned) {
        $error_message = "Your account has been banned.";
    } elseif (isClosedPost($conn, $thread_id)) {
        $error_message = "This post is closed and cannot accept new comments.";
    } elseif ($comment_text === '') {
        $error_message = "Comment cannot be empty.";
    } else {
        $safe_content = mysqli_real_escape_string($conn, $comment_text);
        $user_id = (int)$_SESSION['user_id'];

        $insert_sql = "INSERT INTO comments (thread_id, user_id, content)
                       VALUES ($thread_id, $user_id, '$safe_content')";

        if (mysqli_query($conn, $insert_sql)) {
            header("Location: postSection.php?id=" . $thread_id);
            exit();
        } else {
            $error_message = "Error posting comment.";
        }
    }
}

$thread = null;
$comments_result = null;
$is_closed = false;

if ($thread_id > 0) {
    // Edited by Nolawi: Added threads.user_id
    $thread_sql = "SELECT threads.id, threads.user_id, threads.title,
                          threads.content, threads.reference_url,
                          threads.created_at,
                          users.username, users.profile_pic,
                          sections.section
                   FROM threads
                   JOIN users ON threads.user_id = users.id
                   JOIN sections ON threads.section_id = sections.id
                   WHERE threads.id = $thread_id
                   LIMIT 1";

    $thread_result = mysqli_query($conn, $thread_sql);

    if ($thread_result && mysqli_num_rows($thread_result) === 1) {
        $thread = mysqli_fetch_assoc($thread_result);
        $is_closed = isClosedPost($conn, $thread_id);

        // Edited by Nolawi: Retrieve comment owner ID for delete permissions.
        $comments_sql = "SELECT comments.id, comments.user_id, comments.content, comments.created_at,
                                users.username, users.profile_pic
                         FROM comments
                         JOIN users ON comments.user_id = users.id
                         WHERE comments.thread_id = $thread_id
                         AND comments.parent_comment_id IS NULL
                         ORDER BY comments.created_at ASC";

        $comments_result = mysqli_query($conn, $comments_sql);
    }
}

$page_title = $thread
    ? htmlspecialchars($thread['title']) . ' - The Otter Side'
    : 'Post Not Found - The Otter Side';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" type="image/svg+xml" href="images/otter_logo.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <main class="container">
        <?php if (!$thread): ?>

            <section class="auth-card">
                <h2>Post Not Found</h2>
                <p class="secondary-text">
                    This thread does not exist or the link is missing a post ID.
                </p>
                <div class="auth-links">
                    <a href="home.php">Return to Home</a>
                </div>
            </section>

        <?php else: ?>

            <?php
                $author_pic = !empty($thread['profile_pic'])
                    && file_exists('uploads/' . $thread['profile_pic']);

                $author_initial = strtoupper(substr($thread['username'], 0, 1));

                // Changed by Nolawi to count all comments and replies.
                $count_result = mysqli_query(
                    $conn,
                    "SELECT COUNT(*) AS total FROM comments WHERE thread_id = $thread_id"
                );

                $comment_count = mysqli_fetch_assoc($count_result)['total'];
            ?>

            <div class="post-breadcrumb">
                <a href="main.php?section=<?php echo urlencode($thread['section']); ?>">
                    &larr; Back to <?php echo htmlspecialchars($thread['section']); ?>
                </a>
            </div>

            <article class="post-detail-card">
                <div class="post-detail-header">
                    <a href="profile.php?user=<?php echo urlencode($thread['username']); ?>">
                        <?php if ($author_pic): ?>
                            <img src="uploads/<?php echo htmlspecialchars($thread['profile_pic']); ?>"
                                 alt="Avatar" class="mini-avatar">
                        <?php else: ?>
                            <div class="mini-avatar-placeholder">
                                <?php echo htmlspecialchars($author_initial); ?>
                            </div>
                        <?php endif; ?>
                    </a>

                    <div>
                        <div class="post-meta-line">
                            <span class="section-badge">
                                <?php echo htmlspecialchars($thread['section']); ?>
                            </span>

                            <span class="secondary-text">
                                Posted by
                                <a href="profile.php?user=<?php echo urlencode($thread['username']); ?>">
                                    <?php echo htmlspecialchars($thread['username']); ?>
                                </a>
                                &middot; <?php echo htmlspecialchars($thread['created_at']); ?>
                            </span>
                        </div>

                        <h1 class="post-detail-title">
                            <?php echo htmlspecialchars($thread['title']); ?>
                        </h1>
                    </div>
                </div>

                <div class="post-detail-body">
                    <p><?php echo nl2br(htmlspecialchars($thread['content'])); ?></p>

                    <?php if (!empty($thread['reference_url'])): ?>
                        <p class="post-ref-wrap">
                            <a href="<?php echo htmlspecialchars($thread['reference_url']); ?>"
                               target="_blank" class="ref-link">Reference Link</a>
                        </p>
                    <?php endif; ?>
                </div>
            </article>

            <!-- Existing admin Close Post feature -->
            <?php
                if (isset($_SESSION['username']) &&
                    isAdmin($conn, $_SESSION['username'])) {

                    if (isset($_POST['closePost'])) {
                        $postId = (int)$_POST['closePost'];

                        if ($postId > 0 && $postId == $thread_id) {
                            mysqli_query(
                                $conn,
                                "UPDATE threads SET isClosed=1 WHERE id=$postId"
                            );

                            header("Location: postSection.php?id=" . $thread_id);
                            exit();
                        }
                    }

                    echo "
                    <form method='post'>
                        <input type='hidden' name='closePost' value='$thread_id'>
                        <button type='submit' class='btn-primary'
                                style='padding: 6px 10px; font-size: 12px;'>
                            Close Post
                        </button>
                    </form>
                    ";
                }
            ?>

            <!-- Edited by Nolawi: Delete button for post owner and admins -->
            <?php
                $is_admin = isset($_SESSION['username']) &&
                            isAdmin($conn, $_SESSION['username']);

                $is_owner = isset($_SESSION['user_id']) &&
                            (int)$_SESSION['user_id'] === (int)$thread['user_id'];

                if ($is_admin || $is_owner):
            ?>
                <form method="POST"
                      action="delete_thread.php"
                      onsubmit="return confirm('Are you sure you want to delete this post? Its comments and replies will also be deleted.');"
                      style="margin-top: 10px;">

                    <input type="hidden" name="thread_id"
                           value="<?php echo (int)$thread_id; ?>">

                    <button type="submit"
                            style="background-color: #d9534f; color: white;
                                   padding: 8px 12px; border: none;
                                   border-radius: 4px; cursor: pointer;">
                        Delete Post
                    </button>
                </form>
            <?php endif; ?>

            <section class="comment-box-card">
                <h3>Add a Comment</h3>

                <?php if ($error_message !== ""): ?>
                    <p class="msg-error comment-error">
                        <?php echo htmlspecialchars($error_message); ?>
                    </p>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_id'])): ?>

                    <!-- Existing check for banned users and closed posts -->
                    <?php
                        if ($is_banned) {
                            echo "<p>Your account has been banned.</p>";
                        } elseif ($is_closed) {
                            echo "<p>This post is closed and cannot accept new comments.</p>";
                        } else {
                            echo '
                            <form method="POST"
                                  action="postSection.php?id=' . $thread_id . '"
                                  class="comment-form">

                                <textarea name="content" rows="4"
                                          placeholder="Write your reply..."
                                          required></textarea>

                                <button type="submit" class="btn-primary">
                                    Post Comment
                                </button>
                            </form>';
                        }
                    ?>

                <?php else: ?>
                    <p class="secondary-text">
                        <?php if ($is_closed): ?>
                            This post is closed and cannot accept new comments.
                        <?php else: ?>
                            <a href="login.php">Log in</a> or
                            <a href="register.php">Sign up</a> to leave a comment.
                        <?php endif; ?>
                    </p>
                <?php endif; ?>
            </section>

            <section class="comments-section">
                <h3>Comments (<?php echo $comment_count; ?>)</h3>

                <?php if ($comment_count > 0): ?>

                    <?php while ($comment = mysqli_fetch_assoc($comments_result)): ?>

                        <?php
                            $c_pic = !empty($comment['profile_pic'])
                                && file_exists('uploads/' . $comment['profile_pic']);

                            $c_initial = strtoupper(substr($comment['username'], 0, 1));
                        ?>

                        <article class="thread-card comment-item">
                            <div class="comment-header">
                                <a href="profile.php?user=<?php echo urlencode($comment['username']); ?>">
                                    <?php if ($c_pic): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($comment['profile_pic']); ?>"
                                             alt="Avatar" class="mini-avatar">
                                    <?php else: ?>
                                        <div class="mini-avatar-placeholder">
                                            <?php echo htmlspecialchars($c_initial); ?>
                                        </div>
                                    <?php endif; ?>
                                </a>

                                <div>
                                    <a href="profile.php?user=<?php echo urlencode($comment['username']); ?>"
                                       class="result-username">
                                        <?php echo htmlspecialchars($comment['username']); ?>
                                    </a>

                                    <div class="secondary-text">
                                        <?php echo htmlspecialchars($comment['created_at']); ?>
                                    </div>
                                </div>
                            </div>

                            <p class="comment-body">
                                <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                            </p>

                            <!-- Edited by Nolawi: Allow comment owners and admins to delete comments -->
                            <?php
                                $is_comment_owner = isset($_SESSION['user_id']) &&
                                    (int)$_SESSION['user_id'] === (int)$comment['user_id'];
                            ?>
                            <?php if ($is_admin || $is_comment_owner): ?>
                                <form method="POST" action="delete_comment.php"
                                      onsubmit="return confirm('Are you sure you want to delete this comment? Its replies will also be deleted.');">
                                    <input type="hidden" name="comment_id"
                                           value="<?php echo (int)$comment['id']; ?>">
                                    <button type="submit"
                                            style="background-color: #d9534f; color: white;
                                                   padding: 6px 10px; border: none;
                                                   border-radius: 4px; cursor: pointer;">
                                        Delete Comment
                                    </button>
                                </form>
                            <?php endif; ?>

                            <!-- Changed by Nolawi so users can reply to comments -->
                            <?php if (isset($_SESSION['user_id']) && !$is_closed && !$is_banned): ?>
                                <a href="comment.php?thread_id=<?php echo $thread_id; ?>&parent_comment_id=<?php echo $comment['id']; ?>">
                                    Reply
                                </a>
                            <?php endif; ?>

                            <!-- Changed by Nolawi to show replies -->
                            <?php
                                $parent_id = (int)$comment['id'];

                                // Edited by Nolawi: Retrieve reply ID and owner ID for delete permissions.
                                $replies_sql = "SELECT comments.id, comments.user_id, comments.content, comments.created_at,
                                                       users.username
                                                FROM comments
                                                JOIN users ON comments.user_id = users.id
                                                WHERE comments.parent_comment_id = $parent_id
                                                ORDER BY comments.created_at ASC";

                                $replies_result = mysqli_query($conn, $replies_sql);

                                while ($reply = mysqli_fetch_assoc($replies_result)):
                            ?>
                                <div style="margin-left: 30px; padding: 10px;
                                            border-left: 2px solid #4ea8de;">

                                    <strong>
                                        <?php echo htmlspecialchars($reply['username']); ?>
                                    </strong>

                                    <p>
                                        <?php echo nl2br(htmlspecialchars($reply['content'])); ?>
                                    </p>

                                    <!-- Edited by Nolawi: Allow reply owners and admins to delete replies -->
                                    <?php
                                        $is_reply_owner = isset($_SESSION['user_id']) &&
                                            (int)$_SESSION['user_id'] === (int)$reply['user_id'];
                                    ?>
                                    <?php if ($is_admin || $is_reply_owner): ?>
                                        <form method="POST" action="delete_comment.php"
                                              onsubmit="return confirm('Are you sure you want to delete this reply?');">
                                            <input type="hidden" name="comment_id"
                                                   value="<?php echo (int)$reply['id']; ?>">
                                            <button type="submit"
                                                    style="background-color: #d9534f; color: white;
                                                           padding: 5px 9px; border: none;
                                                           border-radius: 4px; cursor: pointer;">
                                                Delete Reply
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <small>
                                        <?php echo htmlspecialchars($reply['created_at']); ?>
                                    </small>
                                </div>
                            <?php endwhile; ?>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>
                    <p class="secondary-text">
                        <?php if ($is_closed): ?>
                            No comments yet.
                        <?php else: ?>
                            No comments yet. Be the first to reply.
                        <?php endif; ?>
                    </p>
                <?php endif; ?>
            </section>

        <?php endif; ?>
    </main>

    <?php include "footer.php"; ?>

</body>
</html>
