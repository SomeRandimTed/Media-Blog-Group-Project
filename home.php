<?php
session_start();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/paginationHelpers.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="styles2.css">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <?php
    include "navbar.php";
    $query = "SELECT * FROM sections";
    $result = mysqli_query($conn, $query);
    echo"
    <main class='container'>
    <section class='threads-section'>
    <h3>Sections</h3>
    ";
    if(isset($_SESSION['username'])){
        $user = $_SESSION['username'];
        if(isAdmin($conn, $user)){
            echo"welcome Admin
            <form action='home.php'>
            <button class='btn-primary' style='padding: 6px 10px; font-size: 12px;' name='newSection' value='new'>New Section</button>
            </form>
            ";
        }
        else{
            echo"welcome user";
        }
    }

    
    echo "<table>";
    if(isset($_GET['newSection']) && $_GET['newSection'] == 'new'){
        echo"
        <form action='home.php'>
        <button class='btn-primary' style='padding: 6px 10px; font-size: 12px;' name='newSection' value='0'>Cancel</button>
        </form>

        <form action='home.php'>
        <tr>
        <td class='thread-card'>
        <input type='text' name='sectionName' required>
        <button class='btn-primary' style='padding: 6px 10px; font-size: 12px;' type='submit'>Submit</button>
        </td>
        </tr>
        </form>
        ";
    }
    if(isset($_GET['sectionName'])){
        $sectionName = $_GET['sectionName'];
        mysqli_query($conn, "INSERT INTO sections(section) VALUES('$sectionName')");
        header('Location: home.php');
    }
    if(isset($_GET['deleteSection']) && isset($_SESSION['username'])){
        $user = $_SESSION['username'];
        if(isAdmin($conn, $user)){
            $sectionId = $_GET['deleteSection'];
            mysqli_query($conn, "DELETE FROM sections WHERE id=$sectionId");
            header('Location: home.php');
        }
    }
    while($row = mysqli_fetch_assoc($result)){
        $index = $row['section']; 
        $sectionId = $row['id'];
        echo"
        <tr>
        <td class='thread-card' name='section' value=$index>
        <div style='display: flex; align-items: center; justify-content: space-between;'>
        <a href='main.php?section=$index'>
        ".$index."
        </a>";
        if(isset($_SESSION['username'])){
            $user = $_SESSION['username'];
            if(isAdmin($conn, $user)){
                echo"
                <form action='home.php'>
                <button class='btn-primary' style='padding: 6px 10px; font-size: 12px;' name='deleteSection' value='$sectionId'>Delete</button>
                </form>
                ";
            }
        }
        echo"
        </div>
        </td>
        </tr>
        ";
    }
    echo"
    </table>
    </section>
    </main>
    ";
    ?>
</body>
</html>
