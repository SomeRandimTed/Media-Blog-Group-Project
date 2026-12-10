<?php
session_start();
require_once __DIR__ . '/db_connect.php';

$error = '';
$success = false;
$section = '';

if (!isset($_SESSION['user_id'])) {
    $error = 'Please log in before creating a post.';
} elseif ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $error = 'Invalid request. Please submit a post using the form.';
} else {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $section = trim($_POST['section'] ?? '');
    $user_id = (int) $_SESSION['user_id'];

    if ($title === '' || $content === '' || $section === '') {
        $error = 'Section, title, and content are required.';
    } else {
        $checkStmt = mysqli_prepare($conn, "SELECT id FROM sections WHERE section = ? LIMIT 1");
        mysqli_stmt_bind_param($checkStmt, 's', $section);
        mysqli_stmt_execute($checkStmt);
        $checkResult = mysqli_stmt_get_result($checkStmt);
        $sectionRow = mysqli_fetch_assoc($checkResult);
        mysqli_stmt_close($checkStmt);

        if (!$sectionRow) {
            $error = 'The selected section does not exist.';
        } else {
            $section_id = (int) $sectionRow['id'];
            $insertStmt = mysqli_prepare($conn, "INSERT INTO threads (section_id, user_id, title, content) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($insertStmt, 'iiss', $section_id, $user_id, $title, $content);

            if (mysqli_stmt_execute($insertStmt)) {
                $success = true;
            } else {
                $error = 'Error creating post. Please try again.';
            }
            mysqli_stmt_close($insertStmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Status - The Otter Side</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="container">
        <div class="ai-card">
            <?php if ($success): ?>
                <div class="msg-success" style="margin: 0 0 18px 0;">
                    Post successfully created in <strong><?php echo htmlspecialchars($section); ?></strong>!
                </div>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="main.php?section=<?php echo urlencode($section); ?>" class="nav-btn">Go to <?php echo htmlspecialchars($section); ?></a>
                    <a href="create_thread.php?section=<?php echo urlencode($section); ?>" class="nav-link" style="align-self: center;">Create another post</a>
                </div>
            <?php else: ?>
                <div class="msg-error" style="margin: 0 0 18px 0;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <a href="create_thread.php" class="nav-btn">Back to Create Post</a>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>