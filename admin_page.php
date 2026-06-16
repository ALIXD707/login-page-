<?php
session_start();

// Redirect to login if not logged in or not an admin
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="text-align:center; margin-top:100px;">
        <h2>Admin Dashboard</h2>
        <p>Welcome, <?= htmlspecialchars($_SESSION['name']); ?>! You have <strong>Admin</strong> access.</p>
        <br>
        <a href="index.php"><button>Logout</button></a>
    </div>
</body>
</html>
