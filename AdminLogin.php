<?php
session_start();
include("connect.php");
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content ="IE=edge">
        <title>Garbage collection System</title>
        <link rel = "stylesheet" href="style.css">
        <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
        <script src="https://kit.fontawesome.com/2a0494ff6e.js" crossorigin="anonymous"></script>
    </head>
    <body>
    <section id ="header">
            <a href="#">SKYBALON</a>
            <div>
            <ul id="navbar">
                <li><a href ="Home.php">Home</a></li>
                <li><a class="active" href ="AdminLogin.php">Admin</a></li>

            </ul>
   
            </div>
          </section>
<div class="AdminLogin">
        <div class="form-cred" id = "Admin.Login">
         <h1 id="Title"> Sign In</h1>
             <form  method="post">
                
            <div class="Input-cred"> 
            <div class = "Input-credentials">
                     <i class="fa-solid fa-user"></i>
                     <input  id="email" name="Name_A" type="text"  placeholder="Admin" required >
                     <div class = "error"></div>
                   </div>

                 <div class = "Input-credentials">
                     <i class="fa-solid fa-envelope"></i>
                     <input  id="email" name="Email_A" type="email"  placeholder="Email" required >
                     <div class = "error"></div>
                   </div>
                 <div class = "Input-credentials">
                     <i class="fa-solid fa-lock"></i>
                     <input  id="password" name="Password_A" type="password"  placeholder="Password"required>
                     <div class = "error"></div>
                   </div>  

              </div>
        
              <input type="submit" class="btn" value="Log In" name="LogInAdmin">
        
             </form>
          </div>
    </div>
    <?php 
    if(isset($_POST['LogInAdmin'])){
        $Name_A = $_POST['Name_A'];
        $Email_A=$_POST['Email_A'];
        $Password_A=$_POST['Password_A'];
    
        $sql="SELECT * FROM admin WHERE Email_A ='$Email_A' and Password_A ='$Password_A'";
        $result=$conn->query($sql);
        if($result->num_rows>0){
            session_start();
            $row=$result ->fetch_assoc();
            $_SESSION['Email_A']=$row['Email_A'];
            header("Location: Admin_Page.php");
            exit();
        }
        else{
            echo "<script> alert('Invalid Email or Password')</script>";
        }
    
    }
?>
