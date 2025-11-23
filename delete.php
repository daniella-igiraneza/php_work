<?php
include "db.php";

// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// SESSION CHECK
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get profile ID from URL
$id = $_GET['id'];

// OPTIONAL: Ensure user can only delete their own profile
$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM*_
