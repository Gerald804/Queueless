<?php

include 'connect.php';

if(isset($_POST['signUp'])){
    $Name=$_POST['name'];
    $Email=$_POST['email'];
    $AreaOfResidence_C=$_POST['areaOfResidence'];
    $Telephone_C = $_POST['phone'];
    $Password=$_POST['password'];
    $Password=md5($Password);

    $checkEmail = "SELECT * FROM user WHERE email ='$Email'";
    $result = $conn->query($checkEmail);
     if($result->num_rows > 0){
        echo "<script> alert('Email already exists go to Sign in')</script>";
     }
     else{
        $insertQuery = "INSERT INTO user (name,email,areaofresidence,phone,password)
        VALUES ('$Name','$Email','$AreaOfResidence_C','$Telephone_C','$Password')";

        if($conn->query($insertQuery)==TRUE){
            header("location: signupcustomer.php");
     }
     else{
        echo "Error:".$conn->error;
     }
}
}

if(isset($_POST['signIn'])){
    $Email=$_POST['email'];
    $Password=$_POST['password'];
    $Password=md5($Password);

    $sql="SELECT * FROM user WHERE email ='$Email' and password ='$Password'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result ->fetch_assoc();
        $_SESSION['email']=$row['email'];
        header("Location: customer.php");
        exit();
    }
    else{
        echo "<script> alert('Invalid Email or Password')</script>";
    }

}