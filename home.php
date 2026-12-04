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
    <table>";
    while($row = mysqli_fetch_assoc($result)){
        $index = $row['section']; 
        echo"
        <tr>
        <td class='thread-card' name='section' value=$index>
        <a href='main.php?section=$index'>
        ".$index."
        </a>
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
