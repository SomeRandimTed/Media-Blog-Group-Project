<?php
session_start();
require_once 'db_connect.php';

if (file_exists('config.php')) {
    require_once 'config.php';
}

$logged_in_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$error_message = "";
$ai_reply = "";
$selected_section = "General";
$user_prompt = "";

$sections_sql = "SELECT section FROM sections ORDER BY id ASC";
$sections_result = mysqli_query($conn, $sections_sql);
$sections = [];
if ($sections_result) {
    while ($row = mysqli_fetch_assoc($sections_result)) {
        $sections[] = $row['section'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($logged_in_id === 0) {
        header("Location: login.php");
        exit();
    }

    $selected_section = trim($_POST['section'] ?? 'General');
    $user_prompt = trim($_POST['prompt'] ?? '');

    if ($user_prompt === '') {
        $error_message = "Please enter a topic or question first.";
    } elseif (!defined('OPENAI_API_KEY') || OPENAI_API_KEY === '' || OPENAI_API_KEY === 'YOUR_OPENAI_API_KEY_HERE') {
        $error_message = "OpenAI API key is not configured in config.php.";
    } else {
        $system_instruction = "You are Otter AI, the helpful mascot assistant for 'The Otter Side', a discussion forum. Help the user brainstorm post ideas, titles, or short background info for the '{$selected_section}' section. Keep answers clear, concise, and ready to inspire a forum post.";

        $payload = [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => $system_instruction],
                ['role' => 'user', 'content' => $user_prompt]
            ],
            'max_tokens' => 400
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

                $safe_section = mysqli_real_escape_string($conn, $selected_section);
                $safe_prompt = mysqli_real_escape_string($conn, $user_prompt);
                $safe_reply = mysqli_real_escape_string($conn, $ai_reply);

                $save_sql = "INSERT INTO ai_history (user_id, section, prompt, response)
                             VALUES ($logged_in_id, '$safe_section', '$safe_prompt', '$safe_reply')";
                mysqli_query($conn, $save_sql);
            } elseif (isset($data['error']['message'])) {
                $error_message = "OpenAI error: " . $data['error']['message'];
            } else {
                $error_message = "Unexpected response from OpenAI.";
            }
        }
    }
}

$history_result = null;
if ($logged_in_id > 0) {
    $history_sql = "SELECT section, prompt, response, created_at
                    FROM ai_history
                    WHERE user_id = $logged_in_id
                    ORDER BY id DESC
                    LIMIT 10";
    $history_result = mysqli_query($conn, $history_sql);
}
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
                    <p class="secondary-text">Need post ideas or quick info before publishing? Ask the otter.</p>
                </div>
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
                    <label for="section">Forum Section</label>
                    <select id="section" name="section" class="ai-select">
                        <?php foreach ($sections as $sec): ?>
                            <option value="<?php echo htmlspecialchars($sec); ?>" <?php echo ($selected_section === $sec) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sec); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="prompt">What do you want to post about?</label>
                    <textarea id="prompt" name="prompt" rows="3" placeholder="Example: Give me 3 fun discussion topics about indie games..." required><?php echo htmlspecialchars($user_prompt); ?></textarea>

                    <button type="submit" class="btn-primary">Ask Otter</button>
                </form>

                <?php if ($ai_reply !== ""): ?>
                    <div class="ai-response-box">
                        <div class="ai-response-header">
                            <strong>Otter's Suggestion</strong>
                            <a href="create_thread.php" class="ref-link">Go to Create Post &rarr;</a>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($ai_reply)); ?></p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <?php if ($logged_in_id > 0): ?>
            <section class="threads-section">
                <h3>My Recent AI Ideas</h3>
                <?php if ($history_result && mysqli_num_rows($history_result) > 0): ?>
                    <?php while ($item = mysqli_fetch_assoc($history_result)): ?>
                        <article class="thread-card">
                            <div class="post-meta-line">
                                <span class="section-badge"><?php echo htmlspecialchars($item['section']); ?></span>
                                <span class="secondary-text"><?php echo htmlspecialchars($item['created_at']); ?></span>
                            </div>
                            <p class="ai-history-prompt"><strong>You asked:</strong> <?php echo htmlspecialchars($item['prompt']); ?></p>
                            <p><?php echo nl2br(htmlspecialchars($item['response'])); ?></p>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="secondary-text">You have not asked Otter AI anything yet.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
    <?php include "footer.php"; ?>
</body>
</html>
