<?php
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    header("Location: Login.php");
    exit();
}

// Include the connection file
include 'connection.php';

// Check if ISBN and Username are passed in the POST request
if (isset($_POST['isbn']) && isset($_POST['username'])) {
    $isbn = $_POST['isbn'];
    $username = $_POST['username']; // Logged-in user's username

    // Check if the book is already reserved by another user
    $checkAvailabilityQuery = "SELECT * FROM ReservedBook WHERE ISBN = ?";
    $stmt = $conn->prepare($checkAvailabilityQuery);
    $stmt->bind_param("s", $isbn);
    $stmt->execute();
    $result = $stmt->get_result();

    // If the book is already reserved by any user (any result returned)
    if ($result->num_rows > 0) {
        echo "This book is already reserved by another user.";
    } else {
        // Check if the user has already reserved the book
        $checkUserReservationQuery = "SELECT * FROM ReservedBook WHERE ISBN = ? AND UserName = ?";
        $stmt = $conn->prepare($checkUserReservationQuery);
        $stmt->bind_param("ss", $isbn, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // If the user has already reserved the book, notify them
            echo "You have already reserved this book!";
        } else {
            // If the book is not reserved by anyone, proceed with the reservation
            $insertQuery = "INSERT INTO ReservedBook (UserName, ISBN, reservation_date) VALUES (?, ?, NOW())";
            $stmt = $conn->prepare($insertQuery);
            $stmt->bind_param("ss", $username, $isbn);

            if ($stmt->execute()) {
                // If reservation is successful, notify the user
                echo "Book reserved successfully!";
            } else {
                echo "Error reserving the book.";
            }
        }
    }
} else {
    echo "Invalid request.";
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>

<html>
    <body>
    <div class="container">
            <!-- Allow user to navigate back to the search page after reserving -->
            <button class="returnBTN" onclick="window.location.href='search.php'">Return</button>
        </div>
    </body>
</html>
