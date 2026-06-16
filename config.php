<?php

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'users_db';

// ✅ FIX: was $user (undefined variable), changed to $username
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
