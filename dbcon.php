<?php

// Define connection to the database using the $conn variable

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "glh";

$conn = new mysqli($host, $user, $pass, $dbname);

// If the connection fails
if ($conn -> connect_error) {
    echo "Connection failed: " . $conn -> connect_error;
}