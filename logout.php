<?php
// Check if logout request is received
session_start();
    // Unset all of the session variables
    session_unset();

    // Destroy the session.
    session_destroy();

    // Redirect to the login page or wherever appropriate
    header("Location: forum.php");
    exit();


?>