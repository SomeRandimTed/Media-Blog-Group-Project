<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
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
            $new_file_name = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $destination = 'uploads/' . $new_file_name;

            if (move_uploaded_file($file_tmp, $destination)) {
                $pic_sql_part = ", profile_pic = '$new_file_name'";
            } else {
                $error_message = "Failed to upload image.";
            }
        }
    }

    if ($error_message === "") {
        $update_sql = "UPDATE users SET bio = '$bio', banner_color = '$banner_color'$pic_sql_part WHERE id = $user_id";
        if (mysqli_query($conn, $update_sql)) {
            $success_message = "Profile updated successfully.";
        } else {
            $error_message = "Error updating profile.";
        }
    }
}

$user_sql = "SELECT username, email, bio, profile_pic, banner_color FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

$banner_color = !empty($user['banner_color']) ? $user['banner_color'] : '#4ea8de';
$has_pic = !empty($user['profile_pic']) && file_exists('uploads/' . $user['profile_pic']);
$initial = strtoupper(substr($user['username'], 0, 1));

$threads_sql = "SELECT id, title, content, reference_url FROM threads WHERE user_id = $user_id ORDER BY id DESC";
$threads_result = mysqli_query($conn, $threads_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <head>
    <meta charset="UTF-8">
    <title>My Profile - The Otter Side</title>
    <link rel="icon" type="image/svg+xml" href="images/otter_logo.svg">
    <link rel="stylesheet" href="style.css">
</head>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="container">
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
                    <p class="secondary-text"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
            </div>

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
        </section>

        <section class="threads-section">
            <h3>My Threads</h3>
            <?php if (mysqli_num_rows($threads_result) > 0): ?>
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
                <p class="secondary-text">You have not created any threads yet.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>