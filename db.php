<?php
$server = "localhost";
$user = "root";
$pass = "";
$dbname = "student_system"; 

$conn = mysqli_connect($server, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
