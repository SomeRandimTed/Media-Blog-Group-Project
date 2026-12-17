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
    <title>The Otter Side</title>
    <link rel="icon" type="image/svg+xml" href="images/otter_logo.svg">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <?php
    include "navbar.php";
    $query = "SELECT * FROM sections";
    $result = mysqli_query($conn, $query);
    echo"
    <main class='container home-layout'>
    <section class='threads-section'>
    <h3>Topics</h3>
    ";
    //if user is admin it'll display button to create new section. If request was made it'll activate block on lines 42-57,
    //which will display <input> for the name of the section. Finally when admin inputs the name of the section it sends request
    //to if block on lines 60-64 that updates database
    if(isset($_SESSION['username'])){
        $user = $_SESSION['username'];
        if(isAdmin($conn, $user)){
            echo"<form action='home.php' style='margin: 8px 0 10px 0;'>
            <button class='btn-primary' style='padding: 6px 10px; font-size: 12px;' name='newSection' value='new'>New Section</button>
            </form>
            ";
        }
    }

    echo "<table class='home-sections-table'>";
    if(isset($_GET['newSection']) && $_GET['newSection'] == 'new'){
        echo"
        <form action='home.php'>
        <button class='btn-primary' style='padding: 6px 10px; font-size: 12px;' name='newSection' value='0'>Cancel</button>
        </form>

        <form action='home.php'>
        <tr>
        <td class='thread-card'>
        <input type='text' name='sectionName' required>
        <button class='btn-primary' style='padding: 6px 10px; font-size: 12px; margin-top: 8px;' type='submit'>Submit</button>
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

    //Displays all existing sections, if user is admin it'll display button to delete section. If delete section request was made it'll activate if block line 62-69
    while($row = mysqli_fetch_assoc($result)){
        $index = $row['section'];
        $sectionId = $row['id'];
        echo"
        <tr>
        <td class='thread-card' name='section' value=$index>
        <div style='display: flex; align-items: center; justify-content: space-between; gap: 10px;'>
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
    <table class='home-welcome-column'>
        <tr>
            <td>
        <section class='home-welcome-box'>
        <div class='home-welcome-text'>
            <h1 class='home-welcome-title'>The Otter <span>Side</span></h1>
            <p>
                Welcome to The Otter Side, a community where you can share your opinions
                and explore different topics. Start your own discussions, comment on posts,
                and exchange ideas with members. We strive to create a safe and welcoming
                space for everyone, so please be kind and respectful.
            </p>
        </div>
        <img src='images/the-otter-side-vertical.svg' alt='The Otter Side Mascot' class='home-otter-vertical'>
        </section>
            </td>
        </tr>
    </table>
    </main>
    ";
    ?>
    <?php include "footer.php"; ?>
</body>
</html>