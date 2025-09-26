<?php

session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    header("Location: Login.php");
    exit();
}

?>

<!DOCTYPE html>

<html>
    <header>
        <h1>Home</h1>

        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    </header>

    <h1>Please select below to search for a book or sign out</h1>

    <div class="container">
        <!-- Redirect to login.php when the Login button is clicked -->
        <button class="searchBTN" onclick="window.location.href='search.php'">Search</button>

        <!-- Redirect to login.php when the Login button is clicked -->
        <button class="viewreservedBTN" onclick="window.location.href='ViewReserved.php'">View Reserved Books</button>
                
        <!-- Redirect to register.php when the Register button is clicked -->
        <button class="logoutBTN" onclick="window.location.href='logout.php'">Log Out</button>

    </div>

</html>