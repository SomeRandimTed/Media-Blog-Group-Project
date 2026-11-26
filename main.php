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
    ?>
    
    <?php                               //Shows all posts
        $query = 'SELECT users.username, threads.title, threads.content, threads.created_at, threads.user_id 
        FROM users JOIN threads ON users.id = threads.user_id'; //query, join username to threads table
              
        // //misqli_query creates an object, meanwhile mysqli_fetch_assoc() creates associative array of this object
        
        
        $result = mysqli_query($conn, $query);      //creating object $result
        
        $postPerPage = 0;
       
        $pagesAmount = ceil(mysqli_num_rows($result) / 10); //ceil() rounds float to bigger int
        
        //Need it to make all table rows allign with each other
        echo"
                <center> 
                    <table id='MainPosts'>
            ";

        while ($row = mysqli_fetch_assoc($result)) { //fetches row by row from 
            if ($postPerPage < 10) {
                echo "
                        <tr>
                        <td id='author'>" . $row['username'] . "</td> <td id='title'>" . $row['title'] . "</td> <td id='time'>" . $row['created_at'] . "</td>
                        </tr>
                ";

            }
            else{
                break;
            }
            $postPerPage++;
        }
        echo "
                </table>
                </center>
                ";

        
        
        renderPageBtns($conn);

    ?>
    
    
    
</body>
</html>
