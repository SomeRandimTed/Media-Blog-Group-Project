<?php
session_start();
require_once __DIR__ . '/db_connect.php';
include"paginationHelpers.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" type="text/css" href="styles.css">
<script>
</script>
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
        echo "<p> Welcome guest <p>
        <form action='login.php'>
        <button>Login</button>
        </form>
        ";
    }
    
    //Whenever user clicks on next page button it sends Get request,
    //so if Get request was send it renders posts for specific page
    //otherwise it goes to else block and displays default data
    if(isset($_GET['pageNum'])){
        $pageNum = $_GET['pageNum'];
        $firstRow = (($pageNum-1)*10)+1; //index of first row in each page, maps each sql row to index based on page
        $lastRow = ($firstRow) + 10;    //index of last row in each page

        $query = "SELECT users.username, threads.title, threads.content,threads.created_at, threads.user_id, threads.id
        FROM users JOIN threads ON users.id = threads.user_id
        WHERE threads.id >= $firstRow AND threads.id <= $lastRow";  //returns rows in domain based on chosen page
        
        renderPosts($conn, $query);
        
        renderPageBtns($conn);
    }

    else{
                                   //Shows all posts
        $query = 'SELECT users.username, threads.title, threads.content, threads.created_at, threads.user_id 
        FROM users JOIN threads ON users.id = threads.user_id'; //query, join username to threads table
              
        // //misqli_query creates an object, meanwhile mysqli_fetch_assoc() creates associative array of this object
        
        
        $result = mysqli_query($conn, $query);      //creating object $result
        
        $postPerPage = 0;
       
        $pagesAmount = ceil(mysqli_num_rows($result) / 10); //ceil() rounds float to bigger int
        
        renderPosts($conn, $query);

        
        
        renderPageBtns($conn);
    }
    ?>
    
    
    
</body>
</html>
