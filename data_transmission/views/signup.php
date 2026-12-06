<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUP</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>My fancy SignUP</h2>
    
    <form action="../controllers/signUpController.php" method="POST">
        <p>
            <label>Full Name:</label><br>
            <input type="text" name="fullname" placeholder="Full Name" required>
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" placeholder="Enter Email" required>
        </p>
        <p>
            <label>Gender:</label><br>
            <input type="text" name="gender" placeholder="Enter your gender" required>
        </p>
        <p>
            <label>Password:</label><br>
            <input type="password" name="password" placeholder="Enter password" required>
        </p>
        <p>
            <label>Confirm Password:</label><br>
            <input type="password" name="confirm_password" placeholder="Confirm password" required>
        </p>
        <button type="submit" name="submit">Create Account</button>
    </form>

    <p>Already have an account? <a href="login.php">Sign In</a></p>
</body>
</html>