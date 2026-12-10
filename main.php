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
<link rel="stylesheet" type="text/css" href="style.css">
<script>
</script>
</head>


<body>
    <?php
    include "navbar.php";
    echo"<br>
    <table class='main-layout'>
    <tr>
    <td class='sections-panel' style='vertical-align:top'>
    <table class='sections-list'>
    ";
    $query = "SELECT * FROM sections";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)){
        $index = $row['section'];
        echo"
        <tr>
        <td class='section-link'>
        <a href='main.php?section=$index'>
        ".$index."
        </a>
        </td>
        </tr>
        ";
    }
    echo "
    </table>
    </td>
    <td class='posts-panel' style='vertical-align:top'>
    ";

    if(isset($_GET['section'])){ 

        $section = $_GET['section'];
        
        echo "
        <table style='width: 100%; margin-bottom: 12px;'>
            <tr>
                <td class='thread-card' style='padding: 12px; text-align: center; font-size: 18px; font-weight: bold;'>
                    Welcome to " . $section . " Section
                </td>
            </tr>
        </table>
        ";


        //Whenever user clicks on next page button it sends Get request,
        //so if Get request was send it renders posts for specific page
        //otherwise it goes to else block and displays default data.
        //It goes to else blog only first time after user choose section.
        if(isset($_GET['pageNum'])){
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
                ORDER BY threads.created_at DESC
                LIMIT 10 OFFSET $skipFrom
            ";  
            
            
            renderPosts($conn, $query);

            renderPageBtns($conn, $section, $pageNum);
        }

        else{
            
            //Shows all posts for particular section if user didn't go to the next page yet
            $query = "SELECT users.username, sections.section, threads.id, threads.section_id, threads.title, threads.content, threads.created_at, threads.user_id 
            FROM users JOIN threads ON users.id = threads.user_id
            JOIN sections ON threads.section_id = sections.id
            WHERE sections.section = '$section'
            ORDER BY threads.created_at DESC
            "; 
            
            $startPage = 1; //default starting value for renderPageBtns;
            
            $result = mysqli_query($conn, $query);     
            
            $postPerPage = 0;
        
            renderPosts($conn, $query);            
            renderPageBtns($conn, $section, $startPage);
        }
    }
    echo "</td></tr></table>";
    ?>
    <?php include "footer.php"; ?>
</body>
</html>
