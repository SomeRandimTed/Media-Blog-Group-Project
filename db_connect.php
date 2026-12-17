<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "media_blog";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>