<?php
session_start();
require_once __DIR__ . '/db_connect.php';
include "paginationHelpers.php";
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href=styles.css>
</head>
<body>
    <h1>Page 2</h1>
    
    <?php
    //TODO everything buid here can be applied on one page main.php
    //create default value for main pageNumber which = 1
    //if not =1 then do everyhting below

    //TODO post renders also can be made as a function becouse I reuse it at least twice, just pass query as and argument
    //because my query changes based on is it first page or any other 

    //TODO login, logout, etc can also be reused so I can make it as a function

    if(isset($_GET['pageNum'])){
        $pageNum = $_GET['pageNum'];
        $firstRow = (($pageNum-1)*10)+1; //index of first row in each page, maps each sql row to index based on page
        $lastRow = ($firstRow) + 10;    //index of last row in each page

        $query = "SELECT users.username, threads.title, threads.content,threads.created_at, threads.user_id, threads.id
        FROM users JOIN threads ON users.id = threads.user_id
        WHERE threads.id >= $firstRow AND threads.id <= $lastRow";  //returns rows in domain based on chosen page
        
        $result = mysqli_query($conn, $query);      //creating object $result
        
        
        $postPerPage = 0;
          
            echo"
                    <center> 
                        <table id='MainPosts'>
                ";
        
        while($row = mysqli_fetch_assoc($result)){  //renders posts for page
            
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
        echo"
                </table>
                </center>
        ";
        
        renderPageBtns($conn);
    }
    ?>
</body>
</html>