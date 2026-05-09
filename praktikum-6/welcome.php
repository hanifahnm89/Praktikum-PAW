<?php
    session_start();
    
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: login.php"); // Redirect if not logged in
        exit;
    
    }
    echo "Welcome, " . $_SESSION["username"] . "!";
    echo "<br><a href='logout.php'>Logout</a>";
?>