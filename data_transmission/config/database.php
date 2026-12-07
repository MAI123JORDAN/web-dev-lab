<?php
// database connection
$username = "mai";
$password = "mai";
$host = "localhost";
$database = "datatrans";

// forcing mysql- to throw exception errors
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect($host, $username, $password, $database);

// verifying connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
    echo "Connection lost";
} else {
    echo "connected successfully";
}

// table create
$query = "CREATE TABLE IF NOT EXISTS user( uid INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100) NOT NULL, email VARCHAR(100) UNIQUE NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, password VARCHAR(100) NOT NULL, gender enum('male', 'female', 'Other') NOT NULL);";

// Insert to database
if(mysqli_query($conn, $query)){
    // echo "Table created successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>