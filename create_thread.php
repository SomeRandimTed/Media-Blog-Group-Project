<?php
session_start();
require_once __DIR__ . '/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$sections = [];
$result = mysqli_query($conn, "SELECT section FROM sections ORDER BY id ASC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $sections[] = $row['section'];
    }
}

$selectedSection = trim($_GET['section'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a Post - The Otter Side</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="container">
        <div class="ai-card">
            <h2 style="margin-bottom: 6px;">Create a New Post</h2>
            <p class="secondary-text" style="margin-bottom: 18px;">Choose a section and share your topic with the community.</p>

            <form action="submit_thread.php" method="POST" class="comment-form">
                <div>
                    <label for="section">Section</label>
                    <select id="section" name="section" class="ai-select" required style="margin-top: 6px;">
                        <option value="" disabled <?php echo $selectedSection === '' ? 'selected' : ''; ?>>Select a section...</option>
                        <?php foreach ($sections as $sec): ?>
                            <option value="<?php echo htmlspecialchars($sec); ?>" <?php echo $selectedSection === $sec ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sec); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="thread_title">Title</label>
                    <input type="text" id="thread_title" name="title" maxlength="150" placeholder="Enter a clear title..." required style="margin-top: 6px;">
                </div>

                <div>
                    <label for="content">Content</label>
                    <textarea id="content" name="content" rows="6" placeholder="Write your post here..." required style="margin-top: 6px;"></textarea>
                </div>

                <div>
                    <button type="submit" class="btn-primary">Publish Post</button>
                </div>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>