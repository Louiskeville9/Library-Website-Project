<?php

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'Library';

//Make connection
$conn = new mysqli($host, $username, $password, $dbname);

//Check the connection
if ($conn->connect_error) {

    die("Connection Failed: " . $conn->connect_error);
}

?>