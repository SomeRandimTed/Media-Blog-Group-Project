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

if ($_SERVER["REQUEST_METHOD"] == "POST" && $thread_id > 0) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $comment_text = trim($_POST['content'] ?? '');
    if ($comment_text === '') {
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

if ($thread_id > 0) {
    $thread_sql = "SELECT threads.id, threads.title, threads.content, threads.reference_url, threads.created_at,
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

        $comments_sql = "SELECT comments.id, comments.content, comments.created_at,
                                users.username, users.profile_pic
                         FROM comments
                         JOIN users ON comments.user_id = users.id
                         WHERE comments.thread_id = $thread_id
                         ORDER BY comments.created_at ASC";
        $comments_result = mysqli_query($conn, $comments_sql);
    }
}

$page_title = $thread ? htmlspecialchars($thread['title']) . ' - The Otter Side' : 'Post Not Found - The Otter Side';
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
                <p class="secondary-text">This thread does not exist or the link is missing a post ID.</p>
                <div class="auth-links">
                    <a href="home.php">Return to Home</a>
                </div>
            </section>
        <?php else: ?>
            <?php
                $author_pic = !empty($thread['profile_pic']) && file_exists('uploads/' . $thread['profile_pic']);
                $author_initial = strtoupper(substr($thread['username'], 0, 1));
                $comment_count = $comments_result ? mysqli_num_rows($comments_result) : 0;
            ?>

            <div class="post-breadcrumb">
                <a href="main.php?section=<?php echo urlencode($thread['section']); ?>">&larr; Back to <?php echo htmlspecialchars($thread['section']); ?></a>
            </div>

            <article class="post-detail-card">
                <div class="post-detail-header">
                    <a href="profile.php?user=<?php echo urlencode($thread['username']); ?>">
                        <?php if ($author_pic): ?>
                            <img src="uploads/<?php echo htmlspecialchars($thread['profile_pic']); ?>" alt="Avatar" class="mini-avatar">
                        <?php else: ?>
                            <div class="mini-avatar-placeholder"><?php echo htmlspecialchars($author_initial); ?></div>
                        <?php endif; ?>
                    </a>
                    <div>
                        <div class="post-meta-line">
                            <span class="section-badge"><?php echo htmlspecialchars($thread['section']); ?></span>
                            <span class="secondary-text">
                                Posted by <a href="profile.php?user=<?php echo urlencode($thread['username']); ?>"><?php echo htmlspecialchars($thread['username']); ?></a>
                                &middot; <?php echo htmlspecialchars($thread['created_at']); ?>
                            </span>
                        </div>
                        <h1 class="post-detail-title"><?php echo htmlspecialchars($thread['title']); ?></h1>
                    </div>
                </div>

                <div class="post-detail-body">
                    <p><?php echo nl2br(htmlspecialchars($thread['content'])); ?></p>
                    <?php if (!empty($thread['reference_url'])): ?>
                        <p class="post-ref-wrap">
                            <a href="<?php echo htmlspecialchars($thread['reference_url']); ?>" target="_blank" class="ref-link">Reference Link</a>
                        </p>
                    <?php endif; ?>
                </div>
            </article>
            
            <!-- EDITED: if user is admin he can see button to close section 
            button sende closePost request, if block checks if request was made, 
            and if it was made it updates isClosed 
            -->
            <?php 
                if (isset($_SESSION['username']) && isAdmin($conn, $_SESSION['username'])){
                    if (isset($_POST['closePost'])) {
                        $postId = $_POST['closePost'];
                        if ($postId > 0 && $postId == $thread_id) {
                            mysqli_query($conn, "UPDATE threads SET isClosed=1 WHERE id=$postId");
                            header("Location: postSection.php?id=" . $thread_id);   
                        }
                    }
                    echo"
                    <form method='post'>
                        <input type='hidden' name='closePost' value='$thread_id'>
                        <button type='submit' class='btn-primary' style='padding: 6px 10px; font-size: 12px;'>Close Post</button>
                    </form>
                    ";
                }
            ?>

            <section class="comment-box-card">
                <h3>Add a Comment</h3>

                <?php if ($error_message !== ""): ?>
                    <p class="msg-error comment-error"><?php echo htmlspecialchars($error_message); ?></p>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- EDITED: If section is closed user won't be able to comment on it 
                    if user was banned he also won't be able to comment 
                    -->
                     
                    <?php 
                    $user_id = $_SESSION['user_id'];
                    $query = mysqli_query($conn, "SELECT isBanned FROM users WHERE id=$user_id");
                    $result = mysqli_fetch_assoc($query);
                    
                    if ($result['isBanned'] == 1){
                        echo"<p>Your account has been baned</p>";
                    }

                    elseif (isClosedPost($conn, $thread_id)){
                        echo"<p>Section is closed.</p>";
                    }
                    else{
                        echo '
                        <form method="POST" action="postSection.php?id=' . $thread_id . '" class="comment-form">
                        <textarea name="content" rows="4" placeholder="Write your reply..." required></textarea>
                        <button type="submit" class="btn-primary">Post Comment</button>
                        </form>';
                    }
                ?>
                <?php else: ?>
                    <p class="secondary-text">
                        <a href="login.php">Log in</a> or <a href="register.php">Sign up</a> to leave a comment.
                    </p>
                <?php endif; ?>
            </section>

            <section class="comments-section">
                <h3>Comments (<?php echo $comment_count; ?>)</h3>

                <?php if ($comment_count > 0): ?>
                    <?php while ($comment = mysqli_fetch_assoc($comments_result)): ?>
                        <?php
                            $c_pic = !empty($comment['profile_pic']) && file_exists('uploads/' . $comment['profile_pic']);
                            $c_initial = strtoupper(substr($comment['username'], 0, 1));
                        ?>
                        <article class="thread-card comment-item">
                            <div class="comment-header">
                                <a href="profile.php?user=<?php echo urlencode($comment['username']); ?>">
                                    <?php if ($c_pic): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($comment['profile_pic']); ?>" alt="Avatar" class="mini-avatar">
                                    <?php else: ?>
                                        <div class="mini-avatar-placeholder"><?php echo htmlspecialchars($c_initial); ?></div>
                                    <?php endif; ?>
                                </a>
                                <div>
                                    <a href="profile.php?user=<?php echo urlencode($comment['username']); ?>" class="result-username"><?php echo htmlspecialchars($comment['username']); ?></a>
                                    <div class="secondary-text"><?php echo htmlspecialchars($comment['created_at']); ?></div>
                                </div>
                            </div>
                            <p class="comment-body"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="secondary-text">No comments yet. Be the first to reply.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
    <?php include "footer.php"; ?>
</body>
</html>