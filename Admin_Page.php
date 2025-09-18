<?php
session_start();
include("connect.php");
?>
<html>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content ="IE=edge">
        <title>Garbage collection System</title>
        <link rel = "stylesheet" href="style.css">
        <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    </head>
    <body>
       <section id ="header">
         <a href="#">SKYBALON</a>
         <div>
         <ul id="navbar">
                <li><a href ="Home.php">Home</a></li>
                <li><a class="active" href ="Admin_Page.php">Admin</a></li\>
            </ul>
        <div>
</section>
<section id="Home">
<h2>Hello</h2>
               <h4 style="text-align: center;"> <?php
                if (isset($_SESSION['Email_A'])){
                 $Email_A=$_SESSION['Email_A'];
                 $query=mysqli_query($conn, "SELECT admin.* FROM admin WHERE admin.Email_A='$Email_A'");
                 while($row=mysqli_fetch_array($query)){
                    echo $row['Name_A'];
                 }
                }
                ?>
            </h4>
            <p style="text-align: center; text-decoration: none;"> <a href="Payments.php" class="btn">Manage Payments</a>
            <a href="Service.php" class="btn">Manage Service Providers</a></p>
            <br>
            <br>
            <a href="logout.php" class="btn">Logout</a>
            
</section>


        </div>
         </div>
         </section>
         </body>
         </html>