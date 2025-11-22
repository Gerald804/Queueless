<?php
session_start();
include 'connect.php'; // Must contain database connection + helper functions

// ---------------------------
// SIGN IN
// ---------------------------
if (isset($_POST['signIn'])) {
    $Email = trim($_POST['email']);
    $Password = $_POST['password'];

    $sql = "SELECT * FROM `user` WHERE `email` = ? LIMIT 1";
    $result = fetchAll($sql, [$Email]);

    if (count($result) > 0) {
        $row = $result[0];

        if (password_verify($Password, $row['password'])) {
            // Correct login → create session
            $_SESSION['email'] = $row['email'];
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
    $AreaOfResidence = trim($_POST['areaofresidence']);
    $Phone = trim($_POST['phone']);
    $Password = $_POST['password'];

    // Secure password hashing
    $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkQuery = "SELECT * FROM `user` WHERE `email` = ? LIMIT 1";
    $result = fetchAll($checkQuery, [$Email]);

    if (count($result) > 0) {
        echo "<script>alert('Email already exists. Please go to Sign in.');</script>";
    } else {
        // INSERT without userID (auto-increment handled by MySQL)
        $insertQuery = "INSERT INTO `user` (`name`, `email`, `areaofresidence`, `phone`, `password`) 
                        VALUES (?, ?, ?, ?, ?)";
        $ok = performQuery($insertQuery, [$Name, $Email, $AreaOfResidence, $Phone, $hashedPassword]);

        if ($ok) {
            header("Location: user.php"); // Redirect after successful registration
            exit();
        } else {
            echo "<script>alert('Error occurred while registering. Please try again.');</script>";
        }
    }
}
?>
