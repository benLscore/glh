<?php

// Log the user out - resume the session then immediately destroy it

session_start();
session_destroy();

// Redirect the user to the home page

header("Location: index.php");