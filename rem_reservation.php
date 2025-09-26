<?php

session_start();

//Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}

include 'connection.php';

if (isset($_POST['remove'])) {

    //Get isbn from the form
    $isbn = $_POST['isbn'];
    $username = $_SESSION['username'];

    // Debugging: Output the values being used
    echo "ISBN: " . htmlspecialchars($isbn) . "<br>";
    echo "Username: " . htmlspecialchars($username) . "<br>";

    $sqlStatement = "DELETE FROM ReservedBook WHERE ISBN = ? AND UserName = ?";

    //Prepare statement and execute
    if($statement = $conn->prepare($sqlStatement)) {
        $statement->bind_param("ss", $isbn, $username); //Bind params

        if ($statement->execute()) {
            //Redirect to reserved book page with message of successful removal
            header("Location: ViewReserved.php?message=Reservation removed successfully");
            exit();
        }
        else {
            header("Location: ViewReserved.php?message=Error removing reservation, Please try again");
            exit();
        }
    }
    else {
        header("Location: ViewReserved.php?message=SQL error, Please try again");
        exit();
    }

}



?>