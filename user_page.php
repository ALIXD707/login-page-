<?php
session_start();

// Redirect to login if not logged in or not a user
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="text-align:center; margin-top:100px;">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['name']); ?>!</h2>
        <p>You are logged in as <strong>User</strong>.</p>
        <br>
        <a href="index.php"><button>Logout</button></a>
    </div>
</body>
</html>
