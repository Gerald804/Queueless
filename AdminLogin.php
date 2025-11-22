<?php
session_start();
include 'connect.php'; // Must contain database connection + helper functions

// ---------------------------
// SIGN IN
// ---------------------------
if (isset($_POST['signIn'])) {
    $Email = trim($_POST['email']);
    $Password = $_POST['password'];

    $sql = "SELECT * FROM `admin` WHERE `email_a` = ? LIMIT 1";
    $result = fetchAll($sql, [$Email]);

    if (count($result) > 0) {
        $row = $result[0];

        if (password_verify($Password, $row['password_a'])) {
            // Correct login → create session
            $_SESSION['email_a'] = $row['email_a'];
            header("Location: user.php");
            exit();
        } else {
            echo "<script>alert('Invalid Email or Password');</script>";
        }
    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}

// ---------------------------
// SIGN UP
// ---------------------------
if (isset($_POST['signUp'])) {
    $Name = trim($_POST['name']);
    $Email = trim($_POST['email']);
    $Password = $_POST['password'];

    // Secure password hashing
    $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkQuery = "SELECT * FROM `admin` WHERE `email_a` = ? LIMIT 1";
    $result = fetchAll($checkQuery, [$Email]);

    if (count($result) > 0) {
        echo "<script>alert('Email already exists. Please go to Sign in.');</script>";
    } else {
        // ✅ Corrected INSERT query (3 columns, 3 placeholders)
        $insertQuery = "INSERT INTO `admin` (`name_a`, `email_a`, `password_a`) 
                        VALUES (?, ?, ?)";
        $ok = performQuery($insertQuery, [$Name, $Email, $hashedPassword]);

        if ($ok) {
            header("Location: Admin_Page.php"); // Redirect after successful registration
            exit();
        } else {
            echo "<script>alert('Error occurred while registering. Please try again.');</script>";
        }
    }
}
?>
