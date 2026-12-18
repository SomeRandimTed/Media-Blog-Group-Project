<?php
session_start();
require_once 'db_connect.php';

$query = trim($_GET['q'] ?? '');
$users = [];
$threads = [];

if ($query !== '') {
    $like = '%' . $query . '%';

    // Search matching users
    $user_stmt = mysqli_prepare(
        $conn,
        "SELECT id, username, bio, profile_pic
         FROM users
         WHERE username LIKE ?
         ORDER BY username ASC
         LIMIT 15"
    );
    mysqli_stmt_bind_param($user_stmt, "s", $like);
    mysqli_stmt_execute($user_stmt);
    $user_res = mysqli_stmt_get_result($user_stmt);
    if ($user_res) {
        while ($row = mysqli_fetch_assoc($user_res)) {
            $users[] = $row;
        }
    }
    mysqli_stmt_close($user_stmt);

    // Search matching posts by title or content
    $thread_stmt = mysqli_prepare(
        $conn,
        "SELECT t.id, t.title, t.content, t.created_at, u.username, s.section
         FROM threads t
         JOIN users u ON t.user_id = u.id
         JOIN sections s ON t.section_id = s.id
         WHERE t.title LIKE ? OR t.content LIKE ?
         ORDER BY t.created_at DESC
         LIMIT 25"
    );
    mysqli_stmt_bind_param($thread_stmt, "ss", $like, $like);
    mysqli_stmt_execute($thread_stmt);
    $thread_res = mysqli_stmt_get_result($thread_stmt);
    if ($thread_res) {
        while ($row = mysqli_fetch_assoc($thread_res)) {
            $threads[] = $row;
        }
    }
    mysqli_stmt_close($thread_stmt);
}

$total_results = count($users) + count($threads);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - The Otter Side</title>
    <link rel="icon" type="image/svg+xml" href="images/otter_logo.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="container">
        <?php if ($query === ''): ?>
            <section class="search-results-card">
                <h2>Search</h2>
                <p class="secondary-text">Type a keyword in the top bar to search for posts or users.</p>
            </section>
        <?php else: ?>
            <section class="search-results-card" style="margin-bottom: 24px;">
                <h2>Search results for "<?php echo htmlspecialchars($query); ?>"</h2>
                <p class="secondary-text">
                    Found <?php echo count($threads); ?> post(s) and <?php echo count($users); ?> user(s).
                </p>
            </section>

            <?php if ($total_results === 0): ?>
                <section class="search-results-card">
                    <p class="secondary-text">No posts or users matched your search. Try another keyword.</p>
                </section>
            <?php else: ?>
                <section class="threads-section" style="margin-bottom: 28px;">
                    <h3>Posts (<?php echo count($threads); ?>)</h3>
                    <?php if (!empty($threads)): ?>
                        <?php foreach ($threads as $thread): ?>
                            <?php
                                $snippet = trim($thread['content']);
                                if (strlen($snippet) > 180) {
                                    $snippet = substr($snippet, 0, 180) . '...';
                                }
                            ?>
                            <article class="thread-card">
                                <div class="post-meta-line">
                                    <span class="section-badge"><?php echo htmlspecialchars($thread['section']); ?></span>
                                    <span class="secondary-text">
                                        Posted by <a href="profile.php?user=<?php echo urlencode($thread['username']); ?>"><?php echo htmlspecialchars($thread['username']); ?></a>
                                        &middot; <?php echo htmlspecialchars($thread['created_at']); ?>
                                    </span>
                                </div>
                                <h4>
                                    <a href="postSection.php?id=<?php echo (int)$thread['id']; ?>">
                                        <?php echo htmlspecialchars($thread['title']); ?>
                                    </a>
                                </h4>
                                <p><?php echo htmlspecialchars($snippet); ?></p>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="secondary-text">No posts matched "<?php echo htmlspecialchars($query); ?>".</p>
                    <?php endif; ?>
                </section>

                <section class="search-results-card">
                    <h3>Users (<?php echo count($users); ?>)</h3>
                    <?php if (!empty($users)): ?>
                        <div class="search-results-list" style="margin-top: 12px;">
                            <?php foreach ($users as $match): ?>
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
                    <?php else: ?>
                        <p class="secondary-text" style="margin-top: 8px;">No users matched "<?php echo htmlspecialchars($query); ?>".</p>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>