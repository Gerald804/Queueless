<?php
session_start();
include("connect.php");

$Name = $_GET['Name'];

$query = "SELECT * FROM servicecredentials WHERE Name = '$Name';";
$result = fetchAll($query);

if (count($result) > 0) {
    // Store the fetched data
    $servicecredentials = $result[0];

        $deleteQuery = "DELETE FROM servicecredentials WHERE Name = '$Name';";
        if (performQuery($deleteQuery)) {
            echo "Service provider has been removed";
        } else {
            echo "Error occurred while deleting service provider. Please try again.";
        }
    }
?>
<br/><br>
<a href="Service.php">Back</a>
