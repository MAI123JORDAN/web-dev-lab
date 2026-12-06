<?php
// database connection
$username = "mai";
$password = "mai";
$host = "localhost";
$database = "datatrans";

$conn = mysqli_connect($host, $username, $password, $database);

// verifying connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "connected successfully";
}

 
?>