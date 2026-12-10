<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// EDITED
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $banResult = mysqli_query($conn, "SELECT isBanned FROM users WHERE id=$userId");
    
    $userStatus = mysqli_fetch_assoc($banResult);
}
?>
<header class="navbar">
    <div class="nav-left">
        <a href="home.php" class="nav-brand">
            <img src="images/otter_logo.svg" alt="The Otter Side Logo" class="nav-logo">
        </a>
        <a href="home.php" class="nav-link">Home</a>
        <a href="otter_ai.php" class="nav-link">Ask Otter</a>
        <!-- EDITED -->
        <?php if (isset($_SESSION['user_id']) && $userStatus && $userStatus['isBanned'] != 1): ?> 
            <a href="create_thread.php" class="nav-btn">+ New Post</a>
        <?php endif; ?>
    </div>

    <form action="profile.php" method="GET" class="nav-search">
        <input type="text" name="user" placeholder="Search user..." required>
        <button type="submit">Search</button>
    </form>

    <div class="nav-right">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php" class="nav-link"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
            <a href="logout.php" class="nav-btn">Log Out</a>
        <?php else: ?>
            <a href="login.php" class="nav-link">Log In</a>
            <a href="register.php" class="nav-btn">Sign Up</a>
        <?php endif; ?>
    </div>
</header>