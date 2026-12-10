<?php
session_start();
require_once 'db_connect.php';

if (file_exists('config.php')) {
    require_once 'config.php';
}

$logged_in_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$error_message = "";
$ai_reply = "";
$selected_section = "All Sections";
$user_prompt = "";

// Load live sections and post counts from MySQL
$sections = [];
$section_counts = [];
$total_threads = 0;

$sections_sql = "SELECT s.section, COUNT(t.id) AS thread_count
                 FROM sections s
                 LEFT JOIN threads t ON t.section_id = s.id
                 GROUP BY s.id, s.section
                 ORDER BY s.id ASC";
$sections_result = mysqli_query($conn, $sections_sql);
if ($sections_result) {
    while ($row = mysqli_fetch_assoc($sections_result)) {
        $sections[] = $row['section'];
        $section_counts[$row['section']] = (int)$row['thread_count'];
        $total_threads += (int)$row['thread_count'];
    }
}

$total_users = 0;
$users_count_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
if ($users_count_res && $u_row = mysqli_fetch_assoc($users_count_res)) {
    $total_users = (int)$u_row['total'];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($logged_in_id === 0) {
        header("Location: login.php");
        exit();
    }

    $posted_section = trim($_POST['section'] ?? 'All Sections');
    if ($posted_section === 'All Sections' || in_array($posted_section, $sections, true)) {
        $selected_section = $posted_section;
    }

    $user_prompt = trim($_POST['prompt'] ?? '');

    if ($user_prompt === '') {
        $error_message = "Please enter a topic or question first.";
    } elseif (!defined('OPENAI_API_KEY') || OPENAI_API_KEY === '' || OPENAI_API_KEY === 'YOUR_OPENAI_API_KEY_HERE') {
        $error_message = "OpenAI API key is not configured in config.php.";
    } else {
        // Fetch live threads from MySQL for AI context
        $recent_threads = [];
        if ($selected_section === 'All Sections') {
            $ctx_sql = "SELECT t.title, LEFT(t.content, 220) AS snippet, t.created_at, t.isClosed, s.section, u.username
                        FROM threads t
                        LEFT JOIN sections s ON t.section_id = s.id
                        LEFT JOIN users u ON t.user_id = u.id
                        ORDER BY t.created_at DESC
                        LIMIT 15";
            $ctx_res = mysqli_query($conn, $ctx_sql);
            if ($ctx_res) {
                while ($row = mysqli_fetch_assoc($ctx_res)) {
                    $recent_threads[] = $row;
                }
            }
        } else {
            $ctx_stmt = mysqli_prepare(
                $conn,
                "SELECT t.title, LEFT(t.content, 220) AS snippet, t.created_at, t.isClosed, s.section, u.username
                 FROM threads t
                 INNER JOIN sections s ON t.section_id = s.id
                 LEFT JOIN users u ON t.user_id = u.id
                 WHERE s.section = ?
                 ORDER BY t.created_at DESC
                 LIMIT 15"
            );
            mysqli_stmt_bind_param($ctx_stmt, "s", $selected_section);
            mysqli_stmt_execute($ctx_stmt);
            $ctx_res = mysqli_stmt_get_result($ctx_stmt);
            if ($ctx_res) {
                while ($row = mysqli_fetch_assoc($ctx_res)) {
                    $recent_threads[] = $row;
                }
            }
            mysqli_stmt_close($ctx_stmt);
        }

        // Build database summary for the prompt
        $section_summary_parts = [];
        foreach ($section_counts as $sec_name => $cnt) {
            $section_summary_parts[] = "{$sec_name}: {$cnt} posts";
        }
        $section_summary = implode(", ", $section_summary_parts);

        $threads_context = "No posts found in this section yet.";
        if (!empty($recent_threads)) {
            $lines = [];
            foreach ($recent_threads as $idx => $t) {
                $num = $idx + 1;
                $author = $t['username'] ?? 'Unknown';
                $sec = $t['section'] ?? 'General';
                $status = !empty($t['isClosed']) ? 'Closed' : 'Open';
                $snippet = preg_replace('/\s+/', ' ', trim($t['snippet'] ?? ''));
                $lines[] = "{$num}. [{$sec} | {$status}] \"{$t['title']}\" by {$author} ({$t['created_at']}): {$snippet}";
            }
            $threads_context = implode("\n", $lines);
        }

        $system_instruction = "You are Otter AI, the helpful mascot assistant for 'The Otter Side', a community discussion forum.\n"
            . "You have live access to the forum's MySQL database snapshot below.\n"
            . "Forum stats: {$total_users} registered members, {$total_threads} total posts ({$section_summary}).\n"
            . "Selected scope: {$selected_section}.\n\n"
            . "Recent posts in this scope:\n{$threads_context}\n\n"
            . "Instructions:\n"
            . "- Use the real posts above when summarizing discussions, answering what users are talking about, or suggesting fresh post ideas that avoid repeating existing threads.\n"
            . "- If asked to draft a post, provide a catchy title and a short, engaging body ready to paste into Create Post.\n"
            . "- Keep responses clear, friendly, and concise. Write in plain text without Markdown symbols like ** or ###.";

        $payload = [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => $system_instruction],
                ['role' => 'user', 'content' => $user_prompt]
            ],
            'max_tokens' => 500
        ];

        $ch = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . OPENAI_API_KEY
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $raw_response = curl_exec($ch);
        $curl_err = curl_error($ch);
        curl_close($ch);

        if ($raw_response === false) {
            $error_message = "Connection error: " . $curl_err;
        } else {
            $data = json_decode($raw_response, true);

            if (isset($data['choices'][0]['message']['content'])) {
                $ai_reply = trim($data['choices'][0]['message']['content']);

                $save_stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO ai_history (user_id, section, prompt, response) VALUES (?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param($save_stmt, "isss", $logged_in_id, $selected_section, $user_prompt, $ai_reply);
                mysqli_stmt_execute($save_stmt);
                mysqli_stmt_close($save_stmt);
            } elseif (isset($data['error']['message'])) {
                $error_message = "OpenAI error: " . $data['error']['message'];
            } else {
                $error_message = "Unexpected response from OpenAI.";
            }
        }
    }
}

$history_items = [];
if ($logged_in_id > 0) {
    $hist_stmt = mysqli_prepare(
        $conn,
        "SELECT section, prompt, response, created_at
         FROM ai_history
         WHERE user_id = ?
         ORDER BY id DESC
         LIMIT 10"
    );
    mysqli_stmt_bind_param($hist_stmt, "i", $logged_in_id);
    mysqli_stmt_execute($hist_stmt);
    $hist_res = mysqli_stmt_get_result($hist_stmt);
    if ($hist_res) {
        while ($row = mysqli_fetch_assoc($hist_res)) {
            $history_items[] = $row;
        }
    }
    mysqli_stmt_close($hist_stmt);
}

$create_post_url = ($selected_section !== 'All Sections')
    ? 'create_thread.php?section=' . urlencode($selected_section)
    : 'create_thread.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ask Otter AI - The Otter Side</title>
    <link rel="icon" type="image/svg+xml" href="images/otter_logo.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="container">
        <section class="ai-card">
            <div class="ai-header">
                <img src="images/otter_logo.svg" alt="Otter AI" class="ai-logo">
                <div>
                    <h1>Ask Otter AI</h1>
                    <p class="secondary-text">Summarize live discussions, brainstorm fresh topics, or draft your next post.</p>
                </div>
            </div>

            <div class="ai-db-status">
                Connected to live forum data: <strong><?php echo $total_threads; ?> posts</strong> across <strong><?php echo count($sections); ?> sections</strong> &middot; <strong><?php echo $total_users; ?> members</strong>
            </div>

            <?php if ($logged_in_id === 0): ?>
                <p class="secondary-text">
                    <a href="login.php">Log in</a> or <a href="register.php">Sign up</a> to ask Otter AI and save your ideas.
                </p>
            <?php else: ?>
                <?php if ($error_message !== ""): ?>
                    <p class="msg-error ai-error"><?php echo htmlspecialchars($error_message); ?></p>
                <?php endif; ?>

                <form method="POST" action="otter_ai.php" class="auth-form">
                    <label for="section">Forum Scope</label>
                    <select id="section" name="section" class="ai-select">
                        <option value="All Sections" <?php echo ($selected_section === 'All Sections') ? 'selected' : ''; ?>>
                            All Sections (<?php echo $total_threads; ?> posts)
                        </option>
                        <?php foreach ($sections as $sec): ?>
                            <option value="<?php echo htmlspecialchars($sec); ?>" <?php echo ($selected_section === $sec) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sec); ?> (<?php echo $section_counts[$sec] ?? 0; ?> posts)
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <div class="ai-quick-prompts">
                        <span class="secondary-text">Quick prompts:</span>
                        <button type="button" class="ai-chip" onclick="setPrompt('Summarize what people are currently discussing in this section.')">Summarize recent posts</button>
                        <button type="button" class="ai-chip" onclick="setPrompt('Suggest 3 fresh post ideas for this section that have not been posted yet.')">Suggest fresh topics</button>
                        <button type="button" class="ai-chip" onclick="setPrompt('Draft a fun discussion post with a catchy title that fits this section.')">Draft a new post</button>
                    </div>

                    <label for="prompt">Ask Otter about the forum or your next post</label>
                    <textarea id="prompt" name="prompt" rows="3" placeholder="Example: What are people talking about in Games right now? Or suggest a new topic..." required><?php echo htmlspecialchars($user_prompt); ?></textarea>

                    <button type="submit" class="btn-primary">Ask Otter</button>
                </form>

                <?php if ($ai_reply !== ""): ?>
                    <div class="ai-response-box">
                        <div class="ai-response-header">
                            <strong>Otter's Response (<?php echo htmlspecialchars($selected_section); ?>)</strong>
                            <a href="<?php echo htmlspecialchars($create_post_url); ?>" class="ref-link">Go to Create Post &rarr;</a>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($ai_reply)); ?></p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <?php if ($logged_in_id > 0): ?>
            <section class="threads-section">
                <h3>My Recent AI History</h3>
                <?php if (!empty($history_items)): ?>
                    <?php foreach ($history_items as $item): ?>
                        <article class="thread-card">
                            <div class="post-meta-line">
                                <span class="section-badge"><?php echo htmlspecialchars($item['section']); ?></span>
                                <span class="secondary-text"><?php echo htmlspecialchars($item['created_at']); ?></span>
                            </div>
                            <p class="ai-history-prompt"><strong>You asked:</strong> <?php echo htmlspecialchars($item['prompt']); ?></p>
                            <p><?php echo nl2br(htmlspecialchars($item['response'])); ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="secondary-text">You have not asked Otter AI anything yet.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php include "footer.php"; ?>

    <script>
        function setPrompt(text) {
            const box = document.getElementById('prompt');
            if (box) {
                box.value = text;
                box.focus();
            }
        }
    </script>
</body>
</html>