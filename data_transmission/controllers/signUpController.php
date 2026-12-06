<?php
// database connection
require_once("../config/database.php");

// print out submitetd information
// print_r($_POST);    //  returns submited info in form of arrays
// var_dump($_POST);   //  returns the datatype of $_POST

// Extracting user post data
if(isset($_POST["submit"])){
    $username = $_POST["fullname"];
    $email = $_POST["email"];
    $gender = $email = $_POST["gender"];
    $password = $_POST["password"];

    // display user data
    // echo "<h1>User Data</h1>";
    // echo "<ul>
    //         <li>Username: $username</li>
    //         <li>Email: $email</li>
    //         <li>Gender: $gender</li>
    //         <li>Yes your password is: $password</li>
    //     </ul>";
}


// table
// query
$query = "CREATE TABLE IF NOT EXISTS user( uid INT PRIMARY KEY AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100) NOT NULL, email VARCHAR(100) UNIQUE NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, password VARCHAR(100) NOT NULL, gender enum('male', 'female', 'Other') NOT NULL);";

// Insert to database
if(mysqli_query($conn, $query)){
    echo "Table created successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}

// $insert = "INSERT INTO `user`(`username`, `email`, `password`, `gender`) VALUES ('$username', '$email', '$password', '$gender');";

// // Insert to database
// if(mysqli_query($conn, $insert)){
//     echo "Registration successfull";
// } else {
//     echo "Error: " . mysqli_error($conn);
// }

//insertion phase
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $conn, 
    "INSERT INTO user (username, email, password, gender) VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hash, $gender);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../views/login.php");
} else {
    // duplicated email
    if (mysqli_errno($conn) === 1062){
        echo "This email is already registered.";
    }else {
        error_log("Signup insertion Error: ". mysqli_error($conn));
        echo "Could not create account.";
    }
}

mysqli_stmt_close($stmt);

?>