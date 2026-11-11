<?php
session_start();
require_once __DIR__ . '/db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>
    <?php
    if(isset($_SESSION['username'])){                          //If user loged in, he'll be able to log out or to check out profile
        echo "<p> Welcome {$_SESSION['username']} <p>";
        echo "<div id='profile'>
            <form action='profile.php'>
                <button>Profile</button>
            </form>
            </div>";
        echo "<div id='logout'>
            <form action='logout.php'>
                <button>Logout</button>
            </form>
            </div>";
    }
    else{
        echo "<p> Welcome guest <p>";
    }
    ?>
    <form action="login.php">
        <button>Login</button>
    </form>
    <?php                               //Shows all posts
        $posts = 'SELECT * FROM THREADS'; //query
        $displayPosts = mysqli_fetch_assoc(mysqli_query($conn, $posts));       
        //misqli_query creates an object, meanwhile mysqli_fetch_assoc() creates associative array of this object
        
        $title = $displayPosts['title'];
        $content = $displayPosts['content'];
        $author = $displayPosts['user_id'];
        echo "Author: {$author} <br>";
        echo "Title: {$title} <br>";
        echo $content;
        
    ?>
    
    
    
</body>
</html>
