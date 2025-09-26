<?php
// Include database connection
include 'connection.php';

// Initialize variables for form data and error messages
$username = "";
$password = "";
$confirmPassword = "";
$mobile = "";
$usernameErr = "";
$passwordErr = "";
$confirmPasswordErr = "";
$mobileErr = "";
$generalErr = "";
$first_name = "";
$first_nameError = "";
$last_name = "";
$last_nameError = "";
$addressLine1 = "";
$addressLine2 = "";
$addressError = "";
$city = "";
$cityError = "";
$telephone = "";
$telephoneError = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $first_name = $_POST['firstname'];
    $last_name = $_POST['surname'];
    $addressLine1 = $_POST['AddressLine1'];
    $addressLine2 = $_POST['AddressLine2'];
    $city = $_POST['city'];
    $telephone = $_POST['telephone'];
    $mobile = $_POST['mobile'];

    // Validate username
    if (empty($username)) {
        $usernameErr = "Username is required";
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT * FROM Users WHERE UserName = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $usernameError = "Username is already taken";
        }
    }

    // Validate password
    if (empty($password)) {
        $passwordError = "Password is required";
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must be at least 6 characters long";
    }

    // Validate confirm password
    if ($password != $confirmPassword) {
        $confirmPasswordErr = "Passwords do not match";
    }

    // Validate mobile number
    if (empty($mobile)) {
        $mobileError = "Mobile number is required";
    }
     elseif (!is_numeric($mobile)) {
        $mobileError = "Invalid mobile number";
    }
     elseif (strlen($mobile) != 10) {
        $mobileError = "Mobile number must be 10 digits long";
    }

    // Validate telephone
    if (empty($telephone)) {
        $telephoneError = "Telephone number required";
    }
     elseif (!is_numeric($telephone)) {
        $telephoneError = "Invalid telephone number";
    }
     elseif (strlen($telephone) > 10) {
        $telephoneError = "Telephone number is too long";
    }

    //Validate first name
    if (empty($first_name)) {
        $first_nameError = "First Name is required";
    }

    //Validate last name
    if (empty($last_name)) {
        $last_nameError = "Last Name is required";
    }

    //Validate addresses
    if (empty($addressLine1) || empty($addressLine2)) {
        $addressError = "Incomplete Address Fields";
    }

    if (empty($city)) {
        $cityError = "City is required";
    }


    // If no errors, proceed to insert into database
    if (empty($usernameErr) && empty($passwordErr) && empty($confirmPasswordErr) && empty($mobileErr)) {
        
        // Insert user into the database
        $stmt = $conn->prepare("INSERT INTO Users (UserName, Password, FirstName, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) VALUES (?, ?, ?)");
        $stmt->bind_param("sssssssss", $username, $password, $first_name, $last_name, $addressLine1, $addressLine2, $city, $telephone, $mobile);

        if ($stmt->execute()) {
            echo "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $generalErr = "Error registering user. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>

    <h2>Register for an Account</h2>

    <!-- Registration Form -->
    <form method="POST">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" value="<?php echo $username; ?>" required>
        <span style="color: red;"><?php echo $usernameErr; ?></span><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>
        <span style="color: red;"><?php echo $passwordErr; ?></span><br><br>

        <label for="confirmPassword">Confirm Password:</label>
        <input type="password" name="confirmPassword" id="confirmPassword" required>
        <span style="color: red;"><?php echo $confirmPasswordErr; ?></span><br><br>

        <label for="firstname">First Name:</label>
        <input type="text" name="firstname" id="Fname" required>
        <span style="color: red;"><?php echo $FnameErr; ?></span><br><br>

        <label for="surname">Surname:</label>
        <input type="text" name="surname" id="Lname" required>
        <span style="color: red;"><?php echo $LnameErr; ?></span><br><br>

        <label for="Address1">Address Line 1:</label>
        <input type="text" name="AddressLine1" id="AddressLine1" required>
        <span style="color: red;"><?php echo $Address1Err; ?></span><br><br>

        <label for="Address2">Address Line 2:</label>
        <input type="text" name="AddressLine2" id="AddressLine2" required>
        <span style="color: red;"><?php echo $Address2Err; ?></span><br><br>

        <label for="city">City:</label>
        <input type="text" name="city" id="city" required>
        <span style="color: red;"><?php echo $passwordErr; ?></span><br><br>

        <label for="telephone">Telephone:</label>
        <input type="text" name="telephone" id="telephone" required>
        <span style="color: red;"><?php echo $passwordErr; ?></span><br><br>

        <label for="mobile">Mobile Number:</label>
        <input type="text" name="mobile" id="mobile" value="<?php echo $mobile; ?>" required>
        <span style="color: red;"><?php echo $mobileErr; ?></span><br><br>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
    
    <span style="color: red;"><?php echo $generalErr; ?></span>

</body>
</html>
