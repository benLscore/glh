<?php

// Check if the user is currently logged in
function check_login() {

    include 'dbcon.php';

    // If the session cookie is not set
    if (!isset($_SESSION["AccountID"])) {
        return false;
    }

    // Check that the user's account still exists in the database

    $result = $conn -> query("SELECT * FROM accounts WHERE AccountID = '{$_SESSION['AccountID']}'");

    if ($result -> num_rows > 0) { // User account exists
        return true;
    } else {
        // User account no longer exists, so log the user out
        header("Location: logout.php");
    }

}