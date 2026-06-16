<?php
session_start();
require 'config.php';

// ✅ FIX 1: was isset($_POST['name']) which also matches during login if a 'name' field existed.
//    Now using isset($_POST['register']) to precisely detect the register form submission.
if (isset($_POST['register'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // ✅ FIX 2: was raw SQL query → SQL Injection risk. Now using prepared statements.
    $checkEmail = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $checkEmail->store_result();

    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = "Email is already registered.";
        $_SESSION['active_form'] = 'register';
    } else {
        // ✅ FIX 3: was raw SQL query → SQL Injection risk. Now using prepared statements.
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        $stmt->execute();
        $stmt->close();
    }

    $checkEmail->close();
    header("Location: index.php");
    exit();
}

// ✅ FIX 4: was isset($_POST['email']) which is ambiguous (both forms send email).
//    Now using isset($_POST['login']) to precisely detect the login form submission.
if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // ✅ FIX 5: was raw SQL query → SQL Injection risk. Now using prepared statements.
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['name']  = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role']  = $user['role'];

            $stmt->close();

            if ($user['role'] === 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: user_page.php");
            }
            exit();
        }
    }

    $stmt->close();
    $_SESSION['login_error'] = "Invalid email or password.";
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}
?>
