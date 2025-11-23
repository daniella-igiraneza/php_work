<?php
include "db.php";

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM profilee");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$profile = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Mini LinkedIn</title>
</head>
<body>
<div class="container">
    <h1>Mini LinkedIn</h1>
    <p><a href="logout.php">Logout</a></p>

    <?php if ($profile): ?>
        <h3><?= htmlspecialchars($profile['name']); ?></h3>
        <p><strong>Bio:</strong> <?= htmlspecialchars($profile['bio']); ?></p>
        <p><strong>Skills:</strong> <?= htmlspecialchars($profile['skills']); ?></p>
        <br>
        <a href="edit.php?id=<?= $profile['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?= $profile['id']; ?>">Delete</a>
    <?php else: ?>
        <p>No profile created yet.</p>
        <a href="create.php">Create Profile</a>
    <?php endif; ?>
</div>
</body>
</html>
