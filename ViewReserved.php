<?php
// Page to display the reserved books for the user that is logged in

session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    header("Location: Login.php");
    exit();
}

// connect to database
include 'connection.php';

// Get logged in user name
$username = $_SESSION['username'];

// SQL statement to get reserved books and their details
$sqlStatement = "SELECT r.ISBN, b.BookTitle, b.Author, b.Year, c.CategoryDescription, r.reservation_date
                 FROM ReservedBook r
                 JOIN Books b ON r.ISBN = b.ISBN
                 LEFT JOIN Category c ON b.Category_ID = c.Category_ID
                 WHERE r.UserName = ?";

$statement = $conn->prepare($sqlStatement);

//Bind username parameter
$statement->bind_param("s", $username);

//Execute
$statement->execute();

//Get result
$sqlResult = $statement->get_result();

// If the user has reserved any books, display them
if ($sqlResult->num_rows > 0) {
    echo "<h1>Your Reserved Books</h1>";
    echo "<table border='1'>";
    echo "<tr><th>ISBN</th><th>Title</th><th>Author</th><th>Year</th><th>Category</th><th>Reservation Date</th></tr>";
    
    // Loop through the reserved books and display them in a table
    while ($row = $sqlResult->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['ISBN']) . "</td>";
        echo "<td>" . htmlspecialchars($row['BookTitle']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Author']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Year']) . "</td>";
        echo "<td>" . htmlspecialchars($row['CategoryDescription']) . "</td>";
        echo "<td>" . htmlspecialchars($row['reservation_date']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    // If no books are reserved, display a message
    echo "<p>You have not reserved any books.</p>";
}

// Close the database connection
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Library Page</title>
    </head>
    <body>

        <!-- Display the logged-in username at the top left -->
        <header>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        </header>

        <div class="container">
            <!-- Allow user to navigate back to the search page after reserving -->
            <button class="returnBTN" onclick="window.location.href='Home2.php'">Return</button>
        </div>
        
    </body>
</html>