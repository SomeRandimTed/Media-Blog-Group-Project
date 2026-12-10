<?php
session_start();
require_once 'db_connect.php';
require_once __DIR__ . '/paginationHelpers.php';

$logged_in_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$search_term = isset($_GET['user']) ? trim($_GET['user']) : '';

if ($search_term === '' && $logged_in_id === 0) {
    header("Location: login.php");
    exit();
}

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && $logged_in_id > 0 && $search_term === '') {
    $bio = mysqli_real_escape_string($conn, $_POST['bio'] ?? '');
    $banner_color = $_POST['banner_color'] ?? '#4ea8de';
    if (!preg_match('/^#[a-fA-F0-9]{6}$/', $banner_color)) {
        $banner_color = '#4ea8de';
    }

    $pic_sql_part = "";

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_name = $_FILES['profile_pic']['name'];
        $file_size = $_FILES['profile_pic']['size'];
        $file_tmp = $_FILES['profile_pic']['tmp_name'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            $error_message = "Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $error_message = "File is too large. Maximum size is 2MB.";
        } else {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            $new_file_name = 'user_' . $logged_in_id . '_' . time() . '.' . $ext;
            $destination = 'uploads/' . $new_file_name;

            if (move_uploaded_file($file_tmp, $destination)) {
                $pic_sql_part = ", profile_pic = '$new_file_name'";
            } else {
                $error_message = "Failed to upload image.";
            }
        }
    }

    if ($error_message === "") {
        $update_sql = "UPDATE users SET bio = '$bio', banner_color = '$banner_color'$pic_sql_part WHERE id = $logged_in_id";
        if (mysqli_query($conn, $update_sql)) {
            $success_message = "Profile updated successfully.";
        } else {
            $error_message = "Error updating profile.";
        }
    }
}

$user = null;
$search_results = [];
$not_found = false;
$is_own_profile = false;
$threads_result = null;
$comments_result = null;

if ($search_term === '') {
    $user_sql = "SELECT id, username, email, bio, profile_pic, banner_color, isBanned FROM users WHERE id = $logged_in_id";
    $user_result = mysqli_query($conn, $user_sql);
    if ($user_result && mysqli_num_rows($user_result) === 1) {
        $user = mysqli_fetch_assoc($user_result);
    } else {
        $not_found = true;
    }
} else {
    $safe_search = mysqli_real_escape_string($conn, $search_term);
    $exact_sql = "SELECT id, username, email, bio, profile_pic, banner_color, isBanned FROM users WHERE username = '$safe_search' LIMIT 1";
    $exact_result = mysqli_query($conn, $exact_sql);

    if ($exact_result && mysqli_num_rows($exact_result) === 1) {
        $user = mysqli_fetch_assoc($exact_result);
    } else {
        $like_sql = "SELECT id, username, email, bio, profile_pic, banner_color, isBanned FROM users WHERE username LIKE '%$safe_search%' ORDER BY username ASC LIMIT 20";
        $like_result = mysqli_query($conn, $like_sql);

        if ($like_result && mysqli_num_rows($like_result) === 1) {
            $user = mysqli_fetch_assoc($like_result);
        } elseif ($like_result && mysqli_num_rows($like_result) > 1) {
            while ($row = mysqli_fetch_assoc($like_result)) {
                $search_results[] = $row;
            }
        } else {
            $not_found = true;
        }
    }
}

if ($user !== null) {
    $profile_id = (int)$user['id'];
    $is_own_profile = ($logged_in_id > 0 && $logged_in_id === $profile_id);
    $banner_color = !empty($user['banner_color']) ? $user['banner_color'] : '#4ea8de';
    $has_pic = !empty($user['profile_pic']) && file_exists('uploads/' . $user['profile_pic']);
    $initial = strtoupper(substr($user['username'], 0, 1));

    $threads_sql = "SELECT id, title, content, reference_url, created_at FROM threads WHERE user_id = $profile_id ORDER BY id DESC";
    $threads_result = mysqli_query($conn, $threads_sql);

    $comments_sql = "SELECT comments.content, comments.created_at, threads.title AS thread_title
                     FROM comments
                     JOIN threads ON comments.thread_id = threads.id
                     WHERE comments.user_id = $profile_id
                     ORDER BY comments.id DESC
                     LIMIT 10";
    $comments_result = mysqli_query($conn, $comments_sql);
}

$page_title = $user ? htmlspecialchars($user['username']) . ' - The Otter Side' : 'User Search - The Otter Side';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" type="image/svg+xml" href="images/otter_logo.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="container">
        <?php if ($not_found): ?>
            <section class="auth-card">
                <h2>User Not Found</h2>
                <p class="secondary-text">No user matched "<?php echo htmlspecialchars($search_term); ?>".</p>
                <div class="auth-links">
                    <a href="home.php">Return to Home</a>
                </div>
            </section>
        <?php elseif (!empty($search_results)): ?>
            <section class="search-results-card">
                <h2>Users matching "<?php echo htmlspecialchars($search_term); ?>"</h2>
                <div class="search-results-list">
                    <?php foreach ($search_results as $match): ?>
                        <?php
                            $match_pic = !empty($match['profile_pic']) && file_exists('uploads/' . $match['profile_pic']);
                            $match_initial = strtoupper(substr($match['username'], 0, 1));
                        ?>
                        <a href="profile.php?user=<?php echo urlencode($match['username']); ?>" class="search-result-item">
                            <?php if ($match_pic): ?>
                                <img src="uploads/<?php echo htmlspecialchars($match['profile_pic']); ?>" alt="Avatar" class="mini-avatar">
                            <?php else: ?>
                                <div class="mini-avatar-placeholder"><?php echo htmlspecialchars($match_initial); ?></div>
                            <?php endif; ?>
                            <div>
                                <div class="result-username"><?php echo htmlspecialchars($match['username']); ?></div>
                                <?php if (!empty($match['bio'])): ?>
                                    <p class="secondary-text"><?php echo htmlspecialchars(substr($match['bio'], 0, 80)); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php else: ?>
            <section class="profile-card">
                <div class="profile-banner" style="background-color: <?php echo htmlspecialchars($banner_color); ?>;"></div>

                <div class="profile-header">
                    <?php if ($has_pic): ?>
                        <img src="uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile Picture" width="120" height="120" class="profile-avatar">
                    <?php else: ?>
                        <div class="avatar-placeholder"><?php echo htmlspecialchars($initial); ?></div>
                    <?php endif; ?>

                    <div class="profile-info">
                        <h1><?php echo htmlspecialchars($user['username']); ?></h1>
                        <!-- TADII EDITED: added ban button in case if user is admin -->
                        <?php 
                            if (isset($_SESSION['username']) && isAdmin($conn, $_SESSION['username']) && !$is_own_profile)
                                // button sends id of the user to the same page,
                                // so block on line 191-198 can use it to update 
                                // isBanned to particular id 
                            echo "<form action='profile.php?user'>
                                <button class='btn-primary' name='banUser' value='ban'>Ban</button>
                                <input type='hidden' name='userId' value='$profile_id'>
                                <input type='hidden' name='user' value='" . htmlspecialchars($user['username']) . "'>
                            </form>
                            ";
                        
                            if (isset($_GET['banUser']) && $_GET['banUser'] == 'ban'){
                                $userId = $_GET['userId'];
                                $query = mysqli_query($conn, "UPDATE users SET isBanned = true WHERE id =$userId");
                                if ($query) {                   //Assigns user to isBanned so block on line 207 can run
                                    $user['isBanned'] = true;
                                }
                            }
                        ?>
                        
                        
                        <?php if ($is_own_profile): ?>
                            <p class="secondary-text"><?php echo htmlspecialchars($user['email']); ?></p>
                        <?php endif; ?>

                        
                    </div>
                </div>

                <?php if (!empty($user['isBanned'])): ?>
                    <p class="msg-error">User was banned</p>
                <?php endif; ?>


                <?php if (!empty($user['bio'])): ?>
                    <div class="profile-bio">
                        <p><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
                    </div>
                <?php elseif (!$is_own_profile): ?>
                    <div class="profile-bio">
                        <p class="secondary-text">This user has not added a bio yet.</p>
                    </div>
                <?php endif; ?>

                <?php if ($is_own_profile): ?>
                    <?php if ($success_message !== ""): ?>
                        <p class="msg-success"><?php echo $success_message; ?></p>
                    <?php endif; ?>

                    <?php if ($error_message !== ""): ?>
                        <p class="msg-error"><?php echo $error_message; ?></p>
                    <?php endif; ?>

                    <form method="POST" action="profile.php" enctype="multipart/form-data" class="profile-form">
                        <h3>Edit Profile</h3>

                        <label for="profile_pic">Profile Picture</label>
                        <input type="file" id="profile_pic" name="profile_pic" accept="image/*">

                        <label for="banner_color">Banner Color</label>
                        <input type="color" id="banner_color" name="banner_color" value="<?php echo htmlspecialchars($banner_color); ?>">

                        <label for="bio">Bio</label>
                        <textarea id="bio" name="bio" rows="4" placeholder="Write something about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>

                        <button type="submit" class="btn-primary">Save Changes</button>
                    </form>
                <?php endif; ?>
            </section>

            <section class="threads-section">
                <h3><?php echo $is_own_profile ? 'My Threads' : 'Threads by ' . htmlspecialchars($user['username']); ?></h3>
                <?php if ($threads_result && mysqli_num_rows($threads_result) > 0): ?>
                    <?php while ($thread = mysqli_fetch_assoc($threads_result)): ?>
                        <article class="thread-card">
                            <h4><?php echo htmlspecialchars($thread['title']); ?></h4>
                            <p><?php echo htmlspecialchars($thread['content']); ?></p>
                            <?php if (!empty($thread['reference_url'])): ?>
                                <a href="<?php echo htmlspecialchars($thread['reference_url']); ?>" target="_blank" class="ref-link">Reference Link</a>
                            <?php endif; ?>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="secondary-text"><?php echo $is_own_profile ? 'You have not created any threads yet.' : 'This user has not created any threads yet.'; ?></p>
                <?php endif; ?>
            </section>

            <section class="comments-section">
                <h3><?php echo $is_own_profile ? 'My Recent Replies' : 'Recent Replies'; ?></h3>
                <?php if ($comments_result && mysqli_num_rows($comments_result) > 0): ?>
                    <?php while ($comment = mysqli_fetch_assoc($comments_result)): ?>
                        <article class="thread-card">
                            <p class="comment-meta">Replied on <strong><?php echo htmlspecialchars($comment['thread_title']); ?></strong> &middot; <?php echo htmlspecialchars($comment['created_at']); ?></p>
                            <p><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="secondary-text"><?php echo $is_own_profile ? 'You have not posted any replies yet.' : 'This user has not posted any replies yet.'; ?></p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
    <?php include "footer.php"; ?>
</body>
</html>