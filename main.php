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

    //TODO figure out how to choose page for specific section only,
    //for now it works only once I choose section it shows me 'homepage' of this section but it shows me nothing once I scroll to next page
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

    if(isset($_GET['section'])){ 
        //FIXED whole block didn't work after I choose page because section wasn't send from first renderPageBtns
        //Solution: I send section as an argument to renderPageBtns
        $section = $_GET['section'];
        
    


        //Whenever user clicks on next page button it sends Get request,
        //so if Get request was send it renders posts for specific page
        //otherwise it goes to else block and displays default data.
        //It goes to else blog only first time after user choose section.
        if(isset($_GET['pageNum'])){
            echo"if statement";
            $pageNum = $_GET['pageNum'];

            $skipFrom = ($pageNum - 1) * 10;

            
            //FIXED query issue, it's had domain based on index of all posts and not based on section id posts that's why it showed only few posts
            //Solution: I used query with LIMIT and OFFSET insead of my previos domains. 

            // returns rows in domain based on chosen page and section
            // it reads next 10 rows and skips rows based on page number,
            // for example on page 2 $skipFrom returns 10, which makes OFFSET skip first 10 rows
            // and by LIMIT it reads next 10 rows
            // https://www.youtube.com/watch?v=q-kZ8Rq58MY
            $query = "SELECT users.username, sections.section, threads.title,
                threads.content, threads.created_at, threads.user_id, threads.id
                FROM users JOIN threads ON users.id = threads.user_id
                JOIN sections ON threads.section_id = sections.id
                WHERE sections.section = '$section'
                ORDER BY threads.created_at
                LIMIT 10 OFFSET $skipFrom
            ";  
            
            
            renderPosts($conn, $query);
            
           

            renderPageBtns($conn, $section);
        }

        else{
            
            //Shows all posts for particular section if user didn't go to the next page yet
            $query = "SELECT users.username, sections.section, sections.id, threads.section_id, threads.title, threads.content, threads.created_at, threads.user_id 
            FROM users JOIN threads ON users.id = threads.user_id
            JOIN sections ON threads.section_id = sections.id
            WHERE sections.section = '$section'
            "; 
            
            
            $result = mysqli_query($conn, $query);      //creating object $result
            
            $postPerPage = 0;
        
            renderPosts($conn, $query);            
            renderPageBtns($conn, $section);
        }
    }
    ?>
    
    
    
</body>
</html>
