<?php

$host="localhost";
$user="root";
$pass="";
$db="queueless";
$conn= new mysqli($host,$user,$pass,$db);
if($conn->connect_error){

    echo "Connection failed" ;
}

    define('DBINFO','mysql:host=localhost;dbname=queueless');
    define('DBUSER','root');
    define('DBPASS','');

    function performQuery($query){
        $con = new PDO(DBINFO,DBUSER,DBPASS);
        $stmt = $con->prepare($query);
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }
    }

    function fetchAll($query){
        $con = new PDO(DBINFO, DBUSER, DBPASS);
        $stmt = $con->query($query);
        return $stmt->fetchAll();
    }
