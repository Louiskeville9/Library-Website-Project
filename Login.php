<?php
session_start(); // Start the session to manage user state

// Include the database connection file
include 'connection.php';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the username and password are not empty
    if (empty($username) || empty($password)) {
        echo "Please enter both username and password.";
        exit();
    }

    // Prepare and execute a query to check if the username exists
    $stmt = $conn->prepare("SELECT * FROM Users WHERE UserName = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // If the user is found in the database
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password using password_verify() if it's hashed
        if ($password == $user["Password"]) {
            // If password matches, start a session and redirect the user
            $_SESSION['username'] = $username; // Store the username in session variable
            header("Location: Home2.php"); // Redirect to a protected page
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No user found with that username!";
    }
}
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Login</title>
    </head>
    <body>
    <header>
        <h1><b><u>Welcome</u></b></h1>
    </header>

        <h2>Login to Your Account</h2>

        <!-- Login Form -->
        <form method="POST">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required><br><br>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br><br>

            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? <a href="register.php">Register here</a></p>

    </body>
    </html>

