<?php
session_start();  // Always start session here

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "linkedin_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
