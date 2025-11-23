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

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch profile
$result = mysqli_query($conn, "SELECT * FROM profile WHERE id=$id AND user_id=$user_id");
$profile = mysqli_fetch_assoc($result);

if (!$profile) {
    header("Location: index.php");
    exit;
}

if (!$profile) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);

    mysqli_query($conn, "UPDATE profile SET name='$name', bio='$bio', skills='$skills' WHERE id=$id AND user_id=$user_id");

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Edit Profile</title>
</head>
<body>
<div class="container">
 <h1>Edit Profile</h1>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($profile['name']); ?>">
        <label>Bio:</label>
        <textarea name="bio"><?= htmlspecialchars($profile['bio']); ?></textarea>
        <label>Skills:</label>
        <input type="text" name="skills" value="<?= htmlspecialchars($profile['skills']); ?>">
        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>
