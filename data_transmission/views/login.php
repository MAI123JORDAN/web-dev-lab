
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Sign In</h2>

    <form action="../controllers/loginController.php" method="POST">
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" placeholder="Enter email" required>
        </p>
        <p>
            <label>Password:</label><br>
            <input type="password" name="password" placeholder="Enter password" required>
        </p>
        <button type="submit">Sign In</button>
    </form>

    <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
    <p><a href="../index.php">Back to Home</a></p>
</body>
</html>