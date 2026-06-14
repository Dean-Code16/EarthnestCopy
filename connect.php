<?php
$servername = "localhost";
$username = "dean_admin";
$password = "THAT@new@password";
$dbname = "earthnest";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


?>